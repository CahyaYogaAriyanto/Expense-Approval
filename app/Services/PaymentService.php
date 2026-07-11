<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(private readonly BudgetService $budgetService) {}

    public function generatePaymentNumber(): string
    {
        $prefix = 'PAY-' . now()->format('Ymd') . '-';
        $last   = Payment::where('payment_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNum = $last
            ? ((int) substr($last->payment_number, -4)) + 1
            : 1;

        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Finance memproses pembayaran (Kondisi 7).
     *
     * Kondisi 7a: Jika budget >= nilai pengajuan → proses pembayaran (Paid)
     * Kondisi 7b: Jika budget < nilai pengajuan → tolak (Rejected)
     *
     * CATATAN: Budget adalah patokan/batas maksimal, TIDAK dikurangi saat payment.
     *
     * @param  Submission  $submission
     * @param  User        $finance
     */
    public function processPayment(Submission $submission, User $finance): void
    {
        DB::transaction(function () use ($submission, $finance) {
            $amount = (float) $submission->amount;
            $categoryId = $submission->category_id;

            // Ambil budget kategori (sebagai patokan)
            $budget = \App\Models\Budget::where('category_id', $categoryId)->first();
            $budgetAmount = $budget ? (float) $budget->budget : 0;
            
            // Kondisi 7b: budget patokan < nilai pengajuan → Ditolak
            if ($budgetAmount < $amount) {
                $submission->update(['status' => Submission::STATUS_REJECTED]);

                Payment::create([
                    'submission_id'  => $submission->id,
                    'payment_number' => $this->generatePaymentNumber(),
                    'finance_id'     => $finance->id,
                    'paid_amount'    => 0,
                    'payment_date'   => now()->toDateString(),
                    'status'         => 'Rejected',
                ]);

                return;
            }

            // Kondisi 7a: budget patokan >= nilai pengajuan → Paid
            // CATATAN: Budget TIDAK dikurangi, hanya sebagai validasi
            $submission->update(['status' => Submission::STATUS_PAID]);

            Payment::create([
                'submission_id'  => $submission->id,
                'payment_number' => $this->generatePaymentNumber(),
                'finance_id'     => $finance->id,
                'paid_amount'    => $amount,
                'payment_date'   => now()->toDateString(),
                'status'         => 'Paid',
            ]);
        });
    }
}
