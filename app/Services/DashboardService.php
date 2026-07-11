<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Submission;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Get full statistics for admin/finance overview.
     */
    public function getOverallStats(): array
    {
        $total        = Submission::count();
        $paid         = Submission::where('status', Submission::STATUS_PAID)->count();
        $rejected     = Submission::where('status', Submission::STATUS_REJECTED)->count();
        $inProgress   = Submission::whereNotIn('status', [
            Submission::STATUS_DRAFT,
            Submission::STATUS_PAID,
            Submission::STATUS_REJECTED,
        ])->count();

        $totalPaidAmount = Payment::where('status', 'Paid')->sum('paid_amount');

        return compact('total', 'paid', 'rejected', 'inProgress', 'totalPaidAmount');
    }

    /**
     * Monthly submission trend (last 6 months).
     */
    public function getMonthlyTrend(): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date     = now()->subMonths($i);
            $months[] = [
                'label'     => $date->format('M Y'),
                'submitted' => Submission::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'paid'      => Submission::where('status', Submission::STATUS_PAID)
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        }
        return $months;
    }

    /**
     * Submission count grouped by status.
     */
    public function getStatusBreakdown(): array
    {
        return Submission::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Top categories by submission count and amount.
     */
    public function getTopCategories(int $limit = 5): array
    {
        return Submission::select(
                'category_id',
                DB::raw('COUNT(*) as submission_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->with('category:id,name')
            ->groupBy('category_id')
            ->orderByDesc('total_amount')
            ->limit($limit)
            ->get()
            ->map(fn($s) => [
                'name'             => $s->category->name ?? '-',
                'submission_count' => $s->submission_count,
                'total_amount'     => (float) $s->total_amount,
            ])
            ->toArray();
    }

    /**
     * Budget utilization per category.
     */
    public function getBudgetUtilization(): array
    {
        return Budget::with('category:id,name')
            ->get()
            ->map(fn($b) => [
                'category'          => $b->category->name ?? '-',
                'budget'            => (float) $b->budget,
                'used'              => (float) $b->used_budget,
                'remaining'         => (float) $b->remaining_budget,
                'utilization_pct'   => $b->budget > 0
                    ? round(($b->used_budget / $b->budget) * 100, 1)
                    : 0,
            ])
            ->toArray();
    }

    /**
     * Pending approval counts per role.
     */
    public function getPendingApprovalsByRole(): array
    {
        return Approval::where('status', 'Pending')
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role')
            ->toArray();
    }

    /**
     * Recent activity log entries.
     */
    public function getRecentActivities(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return \Spatie\Activitylog\Models\Activity::with('causer')
            ->latest()
            ->limit($limit)
            ->get();
    }
}
