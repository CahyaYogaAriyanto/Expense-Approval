<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'submission_id',
        'payment_number',
        'finance_id',
        'paid_amount',
        'payment_date',
        'status',
    ];

    protected $casts = [
        'paid_amount'  => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function finance()
    {
        return $this->belongsTo(User::class, 'finance_id');
    }
}
