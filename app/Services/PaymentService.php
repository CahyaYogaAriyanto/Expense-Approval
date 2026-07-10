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
     * Kondisi 7a: Jika saldo mencukupi → proses pembayaran (Paid)
     * Kondisi 7b: Jika saldo tidak mencukupi → tolak (Rejected)
     *
     * @param  Submission  $submission
     * @param  User        $finance
     * @param  float       $balance    Saldo kas yang dimasukkan Finance
     */
    public function processPayment(Submission $submission, User $finance, float $balance): void
    {
        DB::transaction(function () use ($submission, $finance, $balance) {
            $amount = (float) $submission->amount;

            // Kondisi 7b: saldo tidak mencukupi → Ditolak
            if ($balance < $amount) {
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

            // Kondisi 7a: saldo mencukupi → kurangi budget & tandai Paid
            $this->budgetService->deductBudget($submission->category_id, $amount);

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
