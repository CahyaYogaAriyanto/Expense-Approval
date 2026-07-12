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
    public function getOverallStats(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Submission::query();
        
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $total        = (clone $query)->count();
        $paid         = (clone $query)->where('status', Submission::STATUS_PAID)->count();
        $rejected     = (clone $query)->where('status', Submission::STATUS_REJECTED)->count();
        $inProgress   = (clone $query)->whereNotIn('status', [
            Submission::STATUS_DRAFT,
            Submission::STATUS_PAID,
            Submission::STATUS_REJECTED,
        ])->count();

        $paymentQuery = Payment::where('status', 'Paid');
        if ($startDate || $endDate) {
            $paymentQuery->whereHas('submission', function($q) use ($startDate, $endDate) {
                if ($startDate) $q->whereDate('created_at', '>=', $startDate);
                if ($endDate) $q->whereDate('created_at', '<=', $endDate);
            });
        }
        $totalPaidAmount = $paymentQuery->sum('paid_amount');

        return compact('total', 'paid', 'rejected', 'inProgress', 'totalPaidAmount');
    }

    /**
     * Monthly submission trend (last 6 months).
     */
    public function getMonthlyTrend(?string $startDate = null, ?string $endDate = null): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date     = now()->subMonths($i);
            
            $submittedQuery = Submission::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month);
            
            $paidQuery = Submission::where('status', Submission::STATUS_PAID)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month);
            
            // Apply additional date filters if provided
            if ($startDate) {
                $submittedQuery->whereDate('created_at', '>=', $startDate);
                $paidQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $submittedQuery->whereDate('created_at', '<=', $endDate);
                $paidQuery->whereDate('created_at', '<=', $endDate);
            }
            
            $months[] = [
                'label'     => $date->format('M Y'),
                'submitted' => $submittedQuery->count(),
                'paid'      => $paidQuery->count(),
            ];
        }
        return $months;
    }

    /**
     * Submission count grouped by status.
     */
    public function getStatusBreakdown(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Submission::select('status', DB::raw('COUNT(*) as total'));
        
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        
        return $query->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Top categories by submission count and amount.
     */
    public function getTopCategories(?string $startDate = null, ?string $endDate = null, int $limit = 5): array
    {
        $query = Submission::select(
                'category_id',
                DB::raw('COUNT(*) as submission_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->with('category:id,name');
        
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        
        return $query->groupBy('category_id')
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
     * Dana Dikeluarkan = total amount of PAID submissions per category
     */
    public function getBudgetUtilization(?string $startDate = null, ?string $endDate = null): array
    {
        return Budget::with('category:id,name')
            ->get()
            ->map(function($b) use ($startDate, $endDate) {
                // Calculate dana dikeluarkan from PAID submissions
                $query = Submission::where('category_id', $b->category_id)
                    ->where('status', Submission::STATUS_PAID);
                
                if ($startDate) {
                    $query->whereDate('created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $query->whereDate('created_at', '<=', $endDate);
                }
                
                $danaDigeluarkan = $query->sum('amount');
                $budget = (float) $b->budget;
                
                return [
                    'category'          => $b->category->name ?? '-',
                    'budget'            => $budget,
                    'dana_dikeluarkan'  => (float) $danaDigeluarkan,
                    'utilization_pct'   => $budget > 0
                        ? round(($danaDigeluarkan / $budget) * 100, 1)
                        : 0,
                ];
            })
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
