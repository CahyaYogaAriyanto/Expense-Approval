<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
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
    });
});
