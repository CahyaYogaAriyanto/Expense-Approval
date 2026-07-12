<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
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

    public function processPayment(Submission $submission, User $finance): void
    {
        DB::transaction(function () use ($submission, $finance) {
            $amount = (float) $submission->amount;

            $companyBalance = \App\Models\CompanyBalance::current();
            $currentBalance = $companyBalance ? (float) $companyBalance->balance : 0;
            
            // Saldo perusahaan tidak mencukupi
            if ($currentBalance < $amount) {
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

            // Proses pembayaran
            $companyBalance->deduct($amount);
            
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
