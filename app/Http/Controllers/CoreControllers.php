<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, App};
use App\Models\{DecisionSession, Alternative, Criteria};

// ─── Locale ────────────────────────────────────────────────────────────────
class LocaleController extends Controller
{
    public function switch(string $locale)
    {
        session(['locale' => $locale]);
        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }
        return back();
    }
}

// ─── Auth ───────────────────────────────────────────────────────────────────
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email yoki parol noto\'g\'ri.'])->onlyInput('email');
        }

        if (!auth()->user()->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Hisobingiz o\'chirilgan. Admin bilan bog\'laning.']);
        }

        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

// ─── Dashboard ──────────────────────────────────────────────────────────────
class DashboardController extends Controller
{
    public function index()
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

        // Criteria comparison data for bar chart
        $criteria = Criteria::where('is_active', true)->take(5)->get();
        $locale   = app()->getLocale();

        $comparisonLabels = $criteria->map(fn($c) => $c->{"name_$locale"} ?? $c->name_uz)->toArray();

        $localScores   = [];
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

        // Top ranked alternatives from approved sessions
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
