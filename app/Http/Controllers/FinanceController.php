<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use App\Models\Submission;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function waitingPayment(): View
    {
        $submissions = Submission::with(['user', 'category'])
            ->where('status', Submission::STATUS_WAITING_FINANCE)
            ->latest()
            ->paginate(10);

        return view('finance.waiting', compact('submissions'));
    }

    public function show(Submission $submission): View
    {
        if ($submission->status !== Submission::STATUS_WAITING_FINANCE) {
            abort(404);
        }
        $submission->load(['user', 'category', 'approvals.approver']);
        return view('finance.show', compact('submission'));
    }

    public function processPayment(PaymentRequest $request, Submission $submission): RedirectResponse
    {
        if ($submission->status !== Submission::STATUS_WAITING_FINANCE) {
            return redirect()->back()->with('error', 'Pengajuan tidak dalam status menunggu pembayaran.');
        }

        $this->paymentService->processPayment(
            $submission,
            auth()->user(),
            (float) $request->input('balance')
        );

        $fresh   = $submission->fresh();
        $message = $fresh->status === Submission::STATUS_PAID
            ? 'Pembayaran berhasil diproses.'
            : 'Saldo tidak mencukupi. Pengajuan ditolak.';
        $type = $fresh->status === Submission::STATUS_PAID ? 'success' : 'error';

        return redirect()->route('finance.waiting')->with($type, $message);
    }

    public function history(): View
    {
        $payments = Payment::with(['submission.user', 'submission.category', 'finance'])
            ->latest()
            ->paginate(10);

        return view('finance.history', compact('payments'));
    }
}
