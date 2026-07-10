<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $fillable = [
        'submission_id',
        'approver_id',
        'role',
        'status',
        'notes',
        'approved_at',
        'sequence',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
