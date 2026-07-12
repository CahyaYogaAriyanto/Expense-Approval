<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyBalance extends Model
{
    protected $fillable = ['balance'];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    /**
     * Get saldo perusahaan (hanya ada 1 record)
     */
    public static function current(): ?self
    {
        return self::first();
    }

    /**
     * Check apakah saldo cukup untuk pembayaran
     */
    public function isSufficient(float $amount): bool
    {
        return $this->balance >= $amount;
    }

    /**
     * Kurangi saldo
     */
    public function deduct(float $amount): void
    {
        $this->decrement('balance', $amount);
    }

    /**
     * Kembalikan saldo
     */
    public function restore(float $amount): void
    {
        $this->increment('balance', $amount);
    }
}
