<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'is_po_product'];

    protected $casts = [
        'is_po_product' => 'boolean',
    ];

    public function budget()
    {
        return $this->hasOne(Budget::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
