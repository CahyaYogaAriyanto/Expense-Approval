<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Submission;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function waitingPayment(): View
    {
        // Ambil parameter filter dan pagination
        $perPage = request('per_page', 10);
        $search = request('search');
        $category = request('category');
        $startDate = request('start_date');
        $endDate = request('end_date');

        // Validasi perPage
        if (!in_array($perPage, [5, 10, 20])) {
            $perPage = 10;
        }

        // Query submissions
        $query = Submission::with(['user', 'category'])
            ->where('status', Submission::STATUS_WAITING_FINANCE);

        // Filter pencarian (no. pengajuan atau nama pengaju)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('submission_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter kategori
        if ($category) {
            $query->where('category_id', $category);
        }

        // Filter berdasarkan tanggal submit
        if ($startDate) {
            $query->whereDate('submitted_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('submitted_at', '<=', $endDate);
        }

        // Default sorting
        $query->latest();

        // Pagination
        $submissions = $query->paginate($perPage)->appends(request()->query());

        // Ambil semua kategori untuk filter
        $categories = Category::orderBy('name')->get();

        return view('finance.waiting', compact('submissions', 'categories'));
    }

    public function show(Submission $submission): View
    {
        if ($submission->status !== Submission::STATUS_WAITING_FINANCE) {
            abort(404);
        }
        $submission->load(['user', 'category', 'approvals.approver', 'attachments']);
        
        // Ambil saldo perusahaan (bukan budget kategori)
        $companyBalance = \App\Models\CompanyBalance::current();
        
        return view('finance.show', compact('submission', 'companyBalance'));
    }

    public function processPayment(PaymentRequest $request, Submission $submission): RedirectResponse
    {
        if ($submission->status !== Submission::STATUS_WAITING_FINANCE) {
            return redirect()->back()->with('error', 'Pengajuan tidak dalam status menunggu pembayaran.');
        }

        // Cek saldo perusahaan (bukan budget)
        $companyBalance = \App\Models\CompanyBalance::current();
        $currentBalance = $companyBalance ? (float) $companyBalance->balance : 0;
        $amount = (float) $submission->amount;

        $this->paymentService->processPayment(
            $submission,
            auth()->user()
        );

        $fresh = $submission->fresh();
        
        // Generate pesan berdasarkan hasil
        if ($fresh->status === Submission::STATUS_PAID) {
            $message = 'Pembayaran berhasil diproses dan disetujui. Saldo perusahaan telah dikurangi.';
            $type = 'success';
        } else {
            $message = 'Pengajuan ditolak karena saldo perusahaan tidak mencukupi.';
            $type = 'error';
        }

        return redirect()->route('finance.waiting')->with($type, $message);
    }

    public function history(): View
    {
        // Ambil parameter filter dan pagination
        $perPage = request('per_page', 10);
        $search = request('search');
        $category = request('category');
        $startDate = request('start_date');
        $endDate = request('end_date');

        // Validasi perPage
        if (!in_array($perPage, [5, 10, 20])) {
            $perPage = 10;
        }

        // Query payments
        $query = Payment::with(['submission.user', 'submission.category', 'finance']);

        // Filter pencarian (no. pembayaran, no. pengajuan, atau nama pengaju)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhereHas('submission', function ($q2) use ($search) {
                        $q2->where('submission_number', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($q3) use ($search) {
                                $q3->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // Filter kategori
        if ($category) {
            $query->whereHas('submission', function ($q) use ($category) {
                $q->where('category_id', $category);
            });
        }

        // Filter berdasarkan tanggal pembayaran
        if ($startDate) {
            $query->whereDate('payment_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('payment_date', '<=', $endDate);
        }

        // Default sorting
        $query->latest();

        // Pagination
        $payments = $query->paginate($perPage)->appends(request()->query());

        // Ambil semua kategori untuk filter
        $categories = Category::orderBy('name')->get();

        return view('finance.history', compact('payments', 'categories'));
    }

    public function manageBudgets(): View
    {
        // Ambil semua kategori dengan budget
        $categories = Category::with('budget')->orderBy('name')->get();
        
        // Hitung total budget patokan
        $totalBudget = Budget::sum('budget');

        return view('finance.budgets', compact('categories', 'totalBudget'));
    }

    public function updateBudget(Request $request, Budget $budget): RedirectResponse
    {
        $request->validate([
            'budget' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'budget.required' => 'Budget harus diisi.',
            'budget.numeric' => 'Budget harus berupa angka.',
            'budget.min' => 'Budget tidak boleh negatif.',
        ]);

        $newBudget = (float) $request->input('budget');

        // Update budget patokan (tidak ada perhitungan used/remaining)
        $budget->update([
            'budget' => $newBudget,
        ]);

        return redirect()->route('finance.budgets.manage')
            ->with('success', 'Budget patokan kategori ' . $budget->category->name . ' berhasil diupdate menjadi Rp ' . number_format($newBudget, 0, ',', '.') . '.');
    }
}
