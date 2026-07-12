<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Payment;
use App\Models\Submission;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    public function index(Request $request)
    {
        $user     = auth()->user();
        $roleName = $user->role->name ?? '';

        // Get date range from request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = match($roleName) {
            'Staff'    => $this->staffDashboard($user, $startDate, $endDate),
            'SPV'      => $this->spvDashboard($user, $startDate, $endDate),
            'Manager'  => $this->managerDashboard($startDate, $endDate),
            'Director' => $this->directorDashboard($startDate, $endDate),
            'Finance'  => $this->financeDashboard($startDate, $endDate),
            default    => [],
        };

        // Add date filters to data
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;

        return view('dashboard.' . strtolower(str_replace(' ', '_', $roleName)), $data);
    }

    private function staffDashboard($user, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Submission::where('user_id', $user->id);
        
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return [
            'total'    => (clone $query)->count(),
            'draft'    => (clone $query)->where('status', Submission::STATUS_DRAFT)->count(),
            'submitted'=> (clone $query)->whereNotIn('status', [Submission::STATUS_DRAFT, Submission::STATUS_REJECTED, Submission::STATUS_PAID])->count(),
            'rejected' => (clone $query)->where('status', Submission::STATUS_REJECTED)->count(),
            'paid'     => (clone $query)->where('status', Submission::STATUS_PAID)->count(),
            'recent'   => Submission::where('user_id', $user->id)->with('category')->latest()->take(5)->get(),
            'monthly_trend' => $this->dashboardService->getMonthlyTrend($startDate, $endDate),
        ];
    }

    private function spvDashboard($user, ?string $startDate = null, ?string $endDate = null): array
    {
        return [
            'waiting'          => Approval::where('role', 'SPV')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_SPV))->count(),
            'approved_today'   => Approval::where('role', 'SPV')->where('status', 'Approved')
                ->whereDate('approved_at', today())->count(),
            'rejected_today'   => Approval::where('role', 'SPV')->where('status', 'Rejected')
                ->whereDate('approved_at', today())->count(),
            'overall'          => $this->dashboardService->getOverallStats($startDate, $endDate),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend($startDate, $endDate),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown($startDate, $endDate),
        ];
    }

    private function managerDashboard(?string $startDate = null, ?string $endDate = null): array
    {
        return [
            'waiting'          => Approval::where('role', 'Manager')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_MANAGER))->count(),
            'overall'          => $this->dashboardService->getOverallStats($startDate, $endDate),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend($startDate, $endDate),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown($startDate, $endDate),
            'budget_util'      => $this->dashboardService->getBudgetUtilization($startDate, $endDate),
        ];
    }

    private function directorDashboard(?string $startDate = null, ?string $endDate = null): array
    {
        return [
            'waiting'          => Approval::where('role', 'Director')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_DIRECTOR))->count(),
            'overall'          => $this->dashboardService->getOverallStats($startDate, $endDate),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend($startDate, $endDate),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown($startDate, $endDate),
            'top_categories'   => $this->dashboardService->getTopCategories($startDate, $endDate, 5),
            'budget_util'      => $this->dashboardService->getBudgetUtilization($startDate, $endDate),
        ];
    }

    private function financeDashboard(?string $startDate = null, ?string $endDate = null): array
    {
        $paymentQuery = Payment::where('status', 'Paid');
        if ($startDate || $endDate) {
            $paymentQuery->whereHas('submission', function($q) use ($startDate, $endDate) {
                if ($startDate) $q->whereDate('created_at', '>=', $startDate);
                if ($endDate) $q->whereDate('created_at', '<=', $endDate);
            });
        }

        return [
            'waiting_payment'  => Submission::where('status', Submission::STATUS_WAITING_FINANCE)->count(),
            'total_paid'       => (clone $paymentQuery)->count(),
            'total_amount'     => (clone $paymentQuery)->sum('paid_amount'),
            'overall'          => $this->dashboardService->getOverallStats($startDate, $endDate),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend($startDate, $endDate),
            'budget_util'      => $this->dashboardService->getBudgetUtilization($startDate, $endDate),
            'top_categories'   => $this->dashboardService->getTopCategories($startDate, $endDate, 5),
        ];
    }
}
