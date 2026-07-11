<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Submission;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionApiController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    /**
     * GET /api/submissions
     * List submissions with optional filters.
     */
    public function index(Request $request): JsonResponse
    {
        $submissions = Submission::with(['user:id,name', 'category:id,name'])
            ->when($request->status,     fn($q, $v) => $q->where('status', $v))
            ->when($request->user_id,    fn($q, $v) => $q->where('user_id', $v))
            ->when($request->start_date, fn($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->end_date,   fn($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $submissions,
        ]);
    }

    /**
     * GET /api/submissions/{id}
     * Show a single submission with full detail.
     */
    public function show(Submission $submission): JsonResponse
    {
        $submission->load(['user:id,name,email', 'category', 'approvals.approver:id,name', 'payment.finance:id,name']);

        return response()->json([
            'success' => true,
            'data'    => $submission,
        ]);
    }

    /**
     * GET /api/statistics
     * Overall statistics.
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'overall'          => $this->dashboardService->getOverallStats(),
                'monthly_trend'    => $this->dashboardService->getMonthlyTrend(),
                'status_breakdown' => $this->dashboardService->getStatusBreakdown(),
                'top_categories'   => $this->dashboardService->getTopCategories(),
                'budget_util'      => $this->dashboardService->getBudgetUtilization(),
                'pending_approvals'=> $this->dashboardService->getPendingApprovalsByRole(),
            ],
        ]);
    }

    /**
     * GET /api/categories
     * List all categories with budget info.
     */
    public function categories(): JsonResponse
    {
        $categories = Category::with('budget')->get()->map(fn($c) => [
            'id'             => $c->id,
            'name'           => $c->name,
            'is_po_product'  => $c->is_po_product,
            'budget'         => $c->budget ? (float) $c->budget->budget : null,
            'remaining'      => $c->budget ? (float) $c->budget->remaining_budget : null,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $categories,
        ]);
    }

    /**
     * GET /api/activity-log
     * Recent activity log entries (last 50).
     */
    public function activityLog(Request $request): JsonResponse
    {
        $activities = \Spatie\Activitylog\Models\Activity::with('causer:id,name')
            ->when($request->log_name, fn($q, $v) => $q->where('log_name', $v))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'data'    => $activities,
        ]);
    }
}
