<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Alternative;
use App\Models\DecisionSession;
use App\Services\AhpService;
use App\Services\TopsisService;
use App\Services\ComparisonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DecisionSessionController extends Controller
{
    public function __construct(
        private AhpService $ahp,
        private TopsisService $topsis,
        private ComparisonService $comparison
    ) {}

    public function index(Request $request)
    {
        $query = DecisionSession::with('creator')->orderByDesc('updated_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('title_uz', 'like', "%$q%")
                   ->orWhere('title_ru', 'like', "%$q%")
                   ->orWhere('title_en', 'like', "%$q%");
            });
        }

        $sessions = $query->paginate(15)->withQueryString();

        return view('decisions.index', compact('sessions'));
    }

    public function create()
    {
        $alternatives = Alternative::where('is_active', true)->get();
        $criteria     = Criteria::where('is_active', true)->get();

        return view('decisions.create', compact('alternatives', 'criteria'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_uz'         => 'required|string|max:255',
            'title_ru'         => 'required|string|max:255',
            'title_en'         => 'required|string|max:255',
            'method'           => 'required|in:ahp,topsis,combined',
            'alternative_ids'  => 'required|array|min:2',
            'alternative_ids.*'=> 'exists:alternatives,id',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $session = DecisionSession::create([
                'title_uz'   => $validated['title_uz'],
                'title_ru'   => $validated['title_ru'],
                'title_en'   => $validated['title_en'],
                'method'     => $validated['method'],
                'status'     => 'draft',
                'created_by' => Auth::id(),
            ]);

            $session->alternatives()->attach($validated['alternative_ids']);

            $this->logWorkflow($session, null, 'draft', 'Sessiya yaratildi');
        });

        return redirect()->route('decisions.index')
            ->with('success', __('messages.session_created'));
    }


    public function edit(DecisionSession $session)
    {
        abort_unless($session->status === 'draft', 403, __('messages.only_draft_editable'));
        abort_unless(Auth::id() === $session->created_by || Auth::user()->isAdmin(), 403);

        $alternatives = \App\Models\Alternative::where('is_active', true)->get();
        return view('decisions.edit', compact('session', 'alternatives'));
    }

    public function update(Request $request, DecisionSession $session)
    {
        abort_unless($session->status === 'draft', 403, __('messages.only_draft_editable'));
        abort_unless(Auth::id() === $session->created_by || Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'title_uz'          => 'required|string|max:255',
            'title_ru'          => 'required|string|max:255',
            'title_en'          => 'required|string|max:255',
            'method'            => 'required|in:ahp,topsis,combined',
            'alternative_ids'   => 'required|array|min:2',
            'alternative_ids.*' => 'exists:alternatives,id',
        ]);

        $session->update([
            'title_uz' => $validated['title_uz'],
            'title_ru' => $validated['title_ru'],
            'title_en' => $validated['title_en'],
            'method'   => $validated['method'],
        ]);
        $session->alternatives()->sync($validated['alternative_ids']);

        return redirect()->route('decisions.show', $session)
            ->with('success', __('messages.session_updated'));
    }

    public function destroy(DecisionSession $session)
    {
        abort_unless($session->status === 'draft', 403, __('messages.only_draft_deletable'));
        abort_unless(Auth::id() === $session->created_by || Auth::user()->isAdmin(), 403);

        $session->delete();

        return redirect()->route('decisions.index')
            ->with('success', __('messages.session_deleted'));
    }

    public function duplicate(DecisionSession $session)
    {
        $newSession = DecisionSession::create([
            'title_uz'   => $session->title_uz . ' (2)',
            'title_ru'   => $session->title_ru . ' (2)',
            'title_en'   => $session->title_en . ' (2)',
            'method'     => $session->method,
            'status'     => 'draft',
            'created_by' => Auth::id(),
        ]);

        $newSession->alternatives()->attach($session->alternatives->pluck('id'));
        $this->logWorkflow($newSession, null, 'draft', 'Sessiya nusxalandi: #' . $session->id);

        return redirect()->route('decisions.show', $newSession)
            ->with('success', __('messages.session_duplicated'));
    }

    public function show(DecisionSession $session)
    {
        $session->load(['alternatives.scores', 'workflowLogs.user', 'creator', 'approver']);
        $comparisonData = $this->comparison->buildComparisonReport($session);

        return view('decisions.show', compact('session', 'comparisonData'));
    }

    /**
     * Calculate AHP weights and run analysis
     */
    public function calculateAhp(Request $request, DecisionSession $session)
    {
        abort_unless(Auth::user()->canEdit(), 403);

        $validated = $request->validate([
            'matrix'   => 'required|array',
            'matrix.*' => 'array',
        ]);

        $matrix = $validated['matrix'];
        $result = $this->ahp->calculateWeights($matrix);

        if (!$result['is_consistent']) {
            return back()->withErrors([
                'matrix' => __('messages.inconsistent_matrix', [
                    'cr' => $result['consistency_ratio']
                ])
            ]);
        }

        // Update criteria weights
        $criteria = Criteria::where('is_active', true)->get();
        foreach ($criteria as $i => $crit) {
            $crit->update(['weight' => $result['weights'][$i] ?? 0]);
        }

        $session->update([
            'ahp_matrix'        => $matrix,
            'consistency_ratio' => $result['consistency_ratio'],
        ]);

        return redirect()->route('decisions.show', $session)
            ->with('success', __('messages.ahp_calculated', [
                'cr' => $result['consistency_ratio']
            ]));
    }

    /**
     * Run TOPSIS analysis
     */
    public function calculateTopsis(DecisionSession $session)
    {
        abort_unless(Auth::user()->canEdit(), 403);

        $criteria = Criteria::where('is_active', true)->get();
        $alts     = $session->alternatives()->with('scores')->get();

        // Build decision matrix
        $decisionMatrix = [];
        foreach ($alts as $alt) {
            $scoreMap = $alt->scores->keyBy('criteria_id');
            foreach ($criteria as $crit) {
                $decisionMatrix[$alt->id][$crit->id] = (float)($scoreMap[$crit->id]->score ?? 0);
            }
        }

        $weights = $criteria->pluck('weight', 'id')->toArray();
        $types   = $criteria->pluck('type', 'id')->toArray();

        $results = match ($session->method) {
            'ahp'      => $this->topsisFromAhpWeights($decisionMatrix, $weights, $types),
            'topsis'   => $this->topsis->calculate($decisionMatrix, $weights, $types),
            'combined' => $this->topsis->combinedRanking($decisionMatrix, $weights, $types),
        };

        // Save results
        $session->update([
            'topsis_results' => $results,
            'final_rankings' => $results,
            'status'         => 'expert_review',
        ]);

        foreach ($results as $r) {
            $session->alternatives()->updateExistingPivot($r['alternative_id'], [
                'final_score' => $r['closeness_coefficient'] ?? $r['score'] ?? 0,
                'rank'        => $r['rank'],
            ]);
        }

        $this->logWorkflow($session, 'draft', 'expert_review', 'Hisoblash bajarildi');

        return redirect()->route('decisions.show', $session)
            ->with('success', __('messages.topsis_calculated'));
    }

    /**
     * Approve or reject a session (admin only)
     */
    public function updateStatus(Request $request, DecisionSession $session)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'status'  => 'required|in:approved,rejected',
            'comment' => 'nullable|string|max:500',
        ]);

        $oldStatus = $session->status;
        $session->update([
            'status'      => $validated['status'],
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $this->logWorkflow($session, $oldStatus, $validated['status'], $validated['comment'] ?? null);

        return redirect()->route('decisions.show', $session)
            ->with('success', __('messages.status_updated'));
    }

    private function topsisFromAhpWeights(array $matrix, array $weights, array $types): array
    {
        return $this->topsis->calculate($matrix, $weights, $types);
    }


    /**
     * Tasdiqlangan sessiyani "expert_review" ga qaytarish
     */
    public function revokeApproval(Request $request, DecisionSession $session)
    {
        abort_unless(Auth::user()->isAdmin(), 403, 'Faqat admin bekor qila oladi');
        abort_unless($session->status === 'approved', 422, 'Faqat tasdiqlangan sessiyani bekor qilish mumkin');

        $validated = $request->validate([
            'comment' => 'nullable|string|max:500',
        ]);

        $session->update([
            'status'      => 'expert_review',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $this->logWorkflow($session, 'approved', 'expert_review', $validated['comment'] ?? null);

        return redirect()->route('decisions.show', $session)
            ->with('success', __('messages.status_updated'));
    }
    private function logWorkflow(DecisionSession $session, ?string $from, string $to, ?string $comment): void
    {
        $session->workflowLogs()->create([
            'user_id'     => Auth::id(),
            'from_status' => $from ?? 'new',
            'to_status'   => $to,
            'comment'     => $comment,
        ]);
    }
    
}