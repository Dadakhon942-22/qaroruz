<?php
namespace App\Http\Controllers;

use App\Models\DecisionSession;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Services\ComparisonService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function __construct(private ComparisonService $comparison) {}

    public function index()
    {
        $approvedSessions = DecisionSession::where('status', 'approved')
            ->with('creator', 'approver')->orderByDesc('approved_at')->paginate(10);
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
        $criteria      = Criteria::where('is_active', true)->get();
        $locals        = Alternative::where('type', 'local')->where('is_active', true)->with('scores')->get();
        $foreign       = Alternative::where('type', 'foreign')->where('is_active', true)->with('scores')->get();
        $radarLabels   = $criteria->map(fn($c) => $c->getLocalizedName())->toArray();
        $radarDatasets = $this->buildRadarDatasets($locals->merge($foreign), $criteria);
        return view('reports.comparison', compact('criteria', 'locals', 'foreign', 'radarLabels', 'radarDatasets'));
    }

    /**
     * PDF eksport — DomPDF o'rnatilgan bo'lsa ishlaydi
     */
    public function exportPdf(DecisionSession $session)
    {
        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return back()->with('error', __('messages.pdf_not_available'));
        }

        $session->load(['alternatives.scores', 'creator', 'approver']);
        $comparisonData = $this->comparison->buildComparisonReport($session);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact('session', 'comparisonData'));
        return $pdf->download("qaror-{$session->id}.pdf");
    }

    /**
     * Excel eksport — Maatwebsite/Excel o'rnatilgan bo'lsa ishlaydi
     */
    public function exportExcel(DecisionSession $session)
    {
        if (!class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
            return back()->with('error', __('messages.excel_not_available'));
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SessionExport($session),
            "qaror-{$session->id}.xlsx"
        );
    }

    public function compare(Request $request)
    {
        $approvedSessions = DecisionSession::where('status', 'approved')
            ->whereNotNull('final_rankings')
            ->with('alternatives')
            ->orderByDesc('approved_at')
            ->get();

        $session1 = $session2 = null;
        if ($request->filled('s1')) $session1 = DecisionSession::find($request->s1);
        if ($request->filled('s2')) $session2 = DecisionSession::find($request->s2);

        return view('reports.compare', compact('approvedSessions', 'session1', 'session2'));
    }

    private function buildRadarDatasets($alternatives, $criteria): array
    {
        return $alternatives->map(function ($alt) use ($criteria) {
            return [
                'label' => $alt->getLocalizedTitle(),
                'data'  => $criteria->map(fn($c) =>
                    (float)($alt->scores->firstWhere('criteria_id', $c->id)?->score ?? 0)
                )->toArray(),
            ];
        })->toArray();
    }
}