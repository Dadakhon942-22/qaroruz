<?php
namespace App\Http\Controllers;

use App\Models\{DecisionSession, Alternative, Criteria, User};
use App\Services\ComparisonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Auth};

// ─── Report Controller ──────────────────────────────────────────────────────
class ReportController extends Controller
{
    public function __construct(private ComparisonService $comparison) {}

    public function index()
    {
        $approvedSessions = DecisionSession::where('status', 'approved')
            ->with('creator')->orderByDesc('approved_at')->paginate(10);
        return view('reports.index', compact('approvedSessions'));
    }

    public function sessionReport(DecisionSession $session)
    {
        $session->load(['alternatives.scores', 'workflowLogs.user', 'creator', 'approver']);
        $comparisonData = $this->comparison->buildComparisonReport($session);
        return view('reports.session', compact('session', 'comparisonData'));
    }

    public function comparisonReport()
    {
        $criteria = Criteria::where('is_active', true)->get();
        $locals   = Alternative::where('type', 'local')->where('is_active', true)->with('scores')->get();
        $foreign  = Alternative::where('type', 'foreign')->where('is_active', true)->with('scores')->get();
        return view('reports.comparison', compact('criteria', 'locals', 'foreign'));
    }

    public function exportPdf(DecisionSession $session)
    {
        // Uses barryvdh/laravel-dompdf or similar
        $session->load(['alternatives.scores', 'creator', 'approver']);
        $comparisonData = $this->comparison->buildComparisonReport($session);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact('session', 'comparisonData'));
        return $pdf->download("qaror-{$session->id}.pdf");
    }

    public function exportExcel(DecisionSession $session)
    {
        // Uses maatwebsite/excel
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SessionExport($session),
            "qaror-{$session->id}.xlsx"
        );
    }
}

// ─── User Controller ─────────────────────────────────────────────────────────
class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create() { return view('users.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,expert,viewer',
            'locale'   => 'required|in:uz,ru,en',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('users.index')->with('success', 'Foydalanuvchi qo\'shildi');
    }

    public function edit(User $user) { return view('users.edit', compact('user')); }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'role'   => 'required|in:admin,expert,viewer',
            'locale' => 'required|in:uz,ru,en',
        ]);
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Foydalanuvchi yangilandi');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'O\'zingizni o\'chira olmaysiz!']);
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Foydalanuvchi o\'chirildi');
    }

    public function toggle(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Foydalanuvchi holati o\'zgartirildi');
    }
}
