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

        $data = match($roleName) {
            'Staff'    => $this->staffDashboard($user),
            'SPV'      => $this->spvDashboard($user),
            'Manager'  => $this->managerDashboard(),
            'Director' => $this->directorDashboard(),
            'Finance'  => $this->financeDashboard(),
            default    => [],
        };

        return view('dashboard.' . strtolower(str_replace(' ', '_', $roleName)), $data);
    }

    private function staffDashboard($user): array
    {
        return [
            'total'    => Submission::where('user_id', $user->id)->count(),
            'draft'    => Submission::where('user_id', $user->id)->where('status', Submission::STATUS_DRAFT)->count(),
            'submitted'=> Submission::where('user_id', $user->id)->whereNotIn('status', [Submission::STATUS_DRAFT, Submission::STATUS_REJECTED, Submission::STATUS_PAID])->count(),
            'rejected' => Submission::where('user_id', $user->id)->where('status', Submission::STATUS_REJECTED)->count(),
            'paid'     => Submission::where('user_id', $user->id)->where('status', Submission::STATUS_PAID)->count(),
            'recent'   => Submission::where('user_id', $user->id)->with('category')->latest()->take(5)->get(),
            'monthly_trend' => $this->dashboardService->getMonthlyTrend(),
        ];
    }

    private function spvDashboard($user): array
    {
        return [
            'waiting'          => Approval::where('role', 'SPV')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_SPV))->count(),
            'approved_today'   => Approval::where('role', 'SPV')->where('status', 'Approved')
                ->whereDate('approved_at', today())->count(),
            'rejected_today'   => Approval::where('role', 'SPV')->where('status', 'Rejected')
                ->whereDate('approved_at', today())->count(),
            'overall'          => $this->dashboardService->getOverallStats(),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend(),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown(),
        ];
    }

    private function managerDashboard(): array
    {
        return [
            'waiting'          => Approval::where('role', 'Manager')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_MANAGER))->count(),
            'overall'          => $this->dashboardService->getOverallStats(),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend(),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown(),
            'budget_util'      => $this->dashboardService->getBudgetUtilization(),
        ];
    }

    private function directorDashboard(): array
    {
        return [
            'waiting'          => Approval::where('role', 'Director')->where('status', 'Pending')
                ->whereHas('submission', fn($q) => $q->where('status', Submission::STATUS_WAITING_DIRECTOR))->count(),
            'overall'          => $this->dashboardService->getOverallStats(),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend(),
            'status_breakdown' => $this->dashboardService->getStatusBreakdown(),
            'top_categories'   => $this->dashboardService->getTopCategories(),
            'budget_util'      => $this->dashboardService->getBudgetUtilization(),
        ];
    }

    private function financeDashboard(): array
    {
        return [
            'waiting_payment'  => Submission::where('status', Submission::STATUS_WAITING_FINANCE)->count(),
            'total_paid'       => Payment::where('status', 'Paid')->count(),
            'total_amount'     => Payment::where('status', 'Paid')->sum('paid_amount'),
            'overall'          => $this->dashboardService->getOverallStats(),
            'monthly_trend'    => $this->dashboardService->getMonthlyTrend(),
            'budget_util'      => $this->dashboardService->getBudgetUtilization(),
            'top_categories'   => $this->dashboardService->getTopCategories(),
        ];
    }
}
