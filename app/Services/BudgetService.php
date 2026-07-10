<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;

class BudgetService
{
    public function isBudgetSufficient(int $categoryId, float $amount): bool
    {
        $budget = Budget::where('category_id', $categoryId)->first();
        if (!$budget) {
            return false;
        }
        return $budget->isSufficient($amount);
    }

    public function deductBudget(int $categoryId, float $amount): void
    {
        $budget = Budget::where('category_id', $categoryId)->firstOrFail();
        $budget->used_budget      += $amount;
        $budget->remaining_budget -= $amount;
        $budget->save();
    }

    public function restoreBudget(int $categoryId, float $amount): void
    {
        $budget = Budget::where('category_id', $categoryId)->first();
        if ($budget) {
            $budget->used_budget      -= $amount;
            $budget->remaining_budget += $amount;
            $budget->save();
        }
    }
}
