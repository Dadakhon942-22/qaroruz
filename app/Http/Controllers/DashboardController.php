<?php

namespace App\Http\Controllers;

use App\Models\{DecisionSession, Alternative, Criteria};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Viewer uchun oddiy dashboard
        if (Auth::user()->isViewer()) {
            return $this->viewerDashboard();
        }

        // Admin va Expert uchun to'liq dashboard
        return $this->adminExpertDashboard();
    }

    // ── Viewer: faqat tasdiqlangan sessiyalar ──────────────────────────────
    private function viewerDashboard()
    {
        $approvedSessions = DecisionSession::where('status', 'approved')
            ->with('creator', 'approver')
            ->whereNotNull('final_rankings')
            ->orderByDesc('approved_at')
            ->paginate(15);

        $totalApproved  = DecisionSession::where('status', 'approved')->count();
        $totalLocalAlts = Alternative::where('type', 'local')->where('is_active', true)->count();
        $totalForeignAlts = Alternative::where('type', 'foreign')->where('is_active', true)->count();

        return view('dashboard.viewer', compact(
            'approvedSessions',
            'totalApproved',
            'totalLocalAlts',
            'totalForeignAlts'
        ));
    }

    // ── Admin / Expert: to'liq statistika dashboard ────────────────────────
    private function adminExpertDashboard()
    {
        $stats = [
            'sessions'     => DecisionSession::count(),
            'alternatives' => Alternative::where('is_active', true)->count(),
            'criteria'     => Criteria::where('is_active', true)->count(),
            'pending'      => DecisionSession::where('status', 'expert_review')->count(),
        ];

        $recentSessions = DecisionSession::with('creator')
            ->orderByDesc('updated_at')
            ->limit(8)->get();

        $methodCounts = [
            DecisionSession::where('method', 'ahp')->count(),
            DecisionSession::where('method', 'topsis')->count(),
            DecisionSession::where('method', 'combined')->count(),
        ];

        $criteria = Criteria::where('is_active', true)->take(5)->get();
        $locale   = app()->getLocale();

        $comparisonLabels = $criteria->map(fn($c) => $c->{"name_$locale"} ?? $c->name_uz)->toArray();

        $localScores = [];
        $foreignScores = [];
        foreach ($criteria as $crit) {
            $localScores[]   = round(Alternative::where('type', 'local')
                ->join('alternative_scores as s', 'alternatives.id', 's.alternative_id')
                ->where('s.criteria_id', $crit->id)
                ->avg('s.score') ?? 0, 2);
            $foreignScores[] = round(Alternative::where('type', 'foreign')
                ->join('alternative_scores as s', 'alternatives.id', 's.alternative_id')
                ->where('s.criteria_id', $crit->id)
                ->avg('s.score') ?? 0, 2);
        }

        $topRanked = [];
        $approved = DecisionSession::where('status', 'approved')
            ->whereNotNull('final_rankings')
            ->latest()->first();

        if ($approved && $approved->final_rankings) {
            foreach (array_slice($approved->final_rankings, 0, 5) as $r) {
                $alt = Alternative::find($r['alternative_id']);
                if ($alt) {
                    $topRanked[] = [
                        'title' => $alt->getLocalizedTitle(),
                        'score' => $r['closeness_coefficient'] ?? $r['score'] ?? 0,
                        'type'  => $alt->type,
                    ];
                }
            }
        }

        return view('dashboard.index', compact(
            'stats', 'recentSessions', 'methodCounts',
            'comparisonLabels', 'localScores', 'foreignScores', 'topRanked'
        ));
    }
}