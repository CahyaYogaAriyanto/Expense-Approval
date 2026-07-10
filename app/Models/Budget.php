<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['category_id', 'budget', 'used_budget', 'remaining_budget'];

    protected $casts = [
        'budget'           => 'decimal:2',
        'used_budget'      => 'decimal:2',
        'remaining_budget' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isSufficient(float $amount): bool
    {
        return $this->remaining_budget >= $amount;
    }
}
