<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Submission extends Model
{
    use LogsActivity;


    protected $fillable = [
        'submission_number',
        'user_id',
        'category_id',
        'amount',
        'description',
        'attachment',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    // Status constants
    const STATUS_DRAFT           = 'Draft';
    const STATUS_SUBMITTED       = 'Submitted';
    const STATUS_WAITING_SPV     = 'Waiting SPV Approval';
    const STATUS_WAITING_MANAGER = 'Waiting Manager Approval';
    const STATUS_WAITING_DIRECTOR= 'Waiting Director Approval';
    const STATUS_WAITING_FINANCE = 'Waiting Finance';
    const STATUS_PAID            = 'Paid';
    const STATUS_REJECTED        = 'Rejected';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class)->orderBy('sequence');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function attachments()
    {
        return $this->hasMany(SubmissionAttachment::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'amount', 'category_id', 'description'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('submission');
    }

    public function currentApproval()
    {
        return $this->approvals()->where('status', 'Pending')->orderBy('sequence')->first();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            self::STATUS_DRAFT            => 'secondary',
            self::STATUS_SUBMITTED        => 'info',
            self::STATUS_WAITING_SPV,
            self::STATUS_WAITING_MANAGER,
            self::STATUS_WAITING_DIRECTOR => 'warning',
            self::STATUS_WAITING_FINANCE  => 'primary',
            self::STATUS_PAID             => 'success',
            self::STATUS_REJECTED         => 'danger',
            default                       => 'secondary',
        };
    }
}
