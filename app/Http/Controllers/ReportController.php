<?php

namespace App\Http\Controllers;

use App\Exports\PaymentsExport;
use App\Exports\SubmissionsExport;
use App\Models\Category;
use App\Models\Submission;
use App\Services\DashboardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    /**
     * Full statistics dashboard page.
     */
    public function statistics(): \Illuminate\View\View
    {
        // No date filters for statistics overview, show all data
        $overall        = $this->dashboardService->getOverallStats();
        $monthlyTrend   = $this->dashboardService->getMonthlyTrend();
        $statusBreakdown= $this->dashboardService->getStatusBreakdown();
        $topCategories  = $this->dashboardService->getTopCategories();
        $budgetUtil     = $this->dashboardService->getBudgetUtilization();
        $pendingByRole  = $this->dashboardService->getPendingApprovalsByRole();

        return view('reports.statistics', compact(
            'overall', 'monthlyTrend', 'statusBreakdown',
            'topCategories', 'budgetUtil', 'pendingByRole'
        ));
    }

    /**
     * Activity log page.
     */
    public function activityLog(Request $request): \Illuminate\View\View
    {
        $activities = \Spatie\Activitylog\Models\Activity::with('causer')
            ->when($request->log_name, fn($q, $v) => $q->where('log_name', $v))
            ->when($request->causer, fn($q, $v) => $q->whereHas('causer', fn($q2) => $q2->where('name', 'like', "%$v%")))
            ->latest()
            ->paginate(20);

        return view('reports.activity-log', compact('activities'));
    }

    /**
     * Export submissions to Excel.
     */
    public function exportSubmissionsExcel(Request $request): BinaryFileResponse
    {
        $export   = new SubmissionsExport(
            status:    $request->input('status'),
            startDate: $request->input('start_date'),
            endDate:   $request->input('end_date'),
        );
        $filename = 'pengajuan_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download($export, $filename);
    }

    /**
     * Export payments to Excel.
     */
    public function exportPaymentsExcel(Request $request): BinaryFileResponse
    {
        $export   = new PaymentsExport(
            startDate: $request->input('start_date'),
            endDate:   $request->input('end_date'),
        );
        $filename = 'pembayaran_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download($export, $filename);
    }

    /**
     * Export submissions to PDF.
     */
    public function exportSubmissionsPdf(Request $request): Response
    {
        $submissions = Submission::with(['user', 'category', 'payment'])
            ->when($request->input('status'), fn($q, $v) => $q->where('status', $v))
            ->when($request->input('start_date'), fn($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->input('end_date'),   fn($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.submissions', compact('submissions'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('pengajuan_' . now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Export payments to PDF.
     */
    public function exportPaymentsPdf(Request $request): Response
    {
        $payments = \App\Models\Payment::with(['submission.user', 'submission.category', 'finance'])
            ->when($request->input('start_date'), fn($q, $v) => $q->whereDate('payment_date', '>=', $v))
            ->when($request->input('end_date'),   fn($q, $v) => $q->whereDate('payment_date', '<=', $v))
            ->orderByDesc('payment_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.payments', compact('payments'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('pembayaran_' . now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Export single submission detail to PDF.
     */
    public function exportSubmissionDetailPdf(Submission $submission): Response
    {
        $submission->load(['user', 'category', 'approvals.approver', 'payment.finance', 'attachments']);

        $pdf = Pdf::loadView('reports.pdf.submission-detail', compact('submission'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('pengajuan_' . $submission->submission_number . '.pdf');
    }
}
