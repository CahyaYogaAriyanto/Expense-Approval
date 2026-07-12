<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\Api\SubmissionApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

// Auth routes (Breeze)
require __DIR__ . '/auth.php';

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard (role-aware)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Submissions – Staff only
    Route::middleware('role:Staff')->group(function () {
        Route::get('/submissions/create', [SubmissionController::class, 'create'])->name('submissions.create');
        Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
        Route::get('/submissions/{submission}/edit', [SubmissionController::class, 'edit'])->name('submissions.edit');
        Route::put('/submissions/{submission}', [SubmissionController::class, 'update'])->name('submissions.update');
        Route::post('/submissions/{submission}/submit', [SubmissionController::class, 'submit'])->name('submissions.submit');
        Route::delete('/submissions/{submission}/attachments/{attachment}', [SubmissionController::class, 'deleteAttachment'])
            ->name('submissions.attachments.delete');
    });

    // Submissions – Staff can list and view own; others view via policy
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');

    // Approvals – SPV, Manager, Director
    Route::middleware('role:SPV,Manager,Director')->group(function () {
        Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{approval}', [ApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{approval}/process', [ApprovalController::class, 'process'])->name('approvals.process');
    });

    // Finance
    Route::middleware('role:Finance')->group(function () {
        Route::get('/finance/waiting', [FinanceController::class, 'waitingPayment'])->name('finance.waiting');
        Route::get('/finance/history', [FinanceController::class, 'history'])->name('finance.history');
        Route::get('/finance/{submission}', [FinanceController::class, 'show'])->name('finance.show');
        Route::post('/finance/{submission}/pay', [FinanceController::class, 'processPayment'])->name('finance.pay');
        
        // Budget Management
        Route::get('/finance/budgets/manage', [FinanceController::class, 'manageBudgets'])->name('finance.budgets.manage');
        Route::post('/finance/budgets/{budget}/update', [FinanceController::class, 'updateBudget'])->name('finance.budgets.update');
        
        // Payment Export (Finance Only)
        Route::get('/reports/export/payments/excel', [ReportController::class, 'exportPaymentsExcel'])->name('reports.export.payments.excel');
        Route::get('/reports/export/payments/pdf', [ReportController::class, 'exportPaymentsPdf'])->name('reports.export.payments.pdf');
    });

    // Reports & Statistics (Finance, Manager, Director, SPV)
    Route::middleware('role:Finance,Manager,Director,SPV')->group(function () {
        Route::get('/reports/statistics', [ReportController::class, 'statistics'])->name('reports.statistics');
        Route::get('/reports/activity-log', [ReportController::class, 'activityLog'])->name('reports.activity-log');
        Route::get('/reports/export/submissions/excel', [ReportController::class, 'exportSubmissionsExcel'])->name('reports.export.submissions.excel');
        Route::get('/reports/export/submissions/pdf', [ReportController::class, 'exportSubmissionsPdf'])->name('reports.export.submissions.pdf');
    });

    // Single submission PDF export (accessible to owner + approvers)
    Route::get('/submissions/{submission}/export/pdf', [ReportController::class, 'exportSubmissionDetailPdf'])
        ->name('submissions.export.pdf');
});

// ─── API Routes (token-less, session auth for internal use) ──────────────────
Route::prefix('api')->middleware(['auth'])->group(function () {
    Route::get('/submissions',              [SubmissionApiController::class, 'index'])->name('api.submissions.index');
    Route::get('/submissions/{submission}', [SubmissionApiController::class, 'show'])->name('api.submissions.show');
    Route::get('/statistics',               [SubmissionApiController::class, 'statistics'])->name('api.statistics');
    Route::get('/categories',               [SubmissionApiController::class, 'categories'])->name('api.categories');
    Route::get('/activity-log',             [SubmissionApiController::class, 'activityLog'])->name('api.activity-log');
});
