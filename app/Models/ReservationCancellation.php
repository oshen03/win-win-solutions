<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ReservationCancellation extends Model
{
    use HasFactory, LogsActivity;

    public const ACTION_TYPES = [
        'Cancellation_Refund' => 'Cancellation & Refund',
        'Resale_Transfer' => 'Resale / Equity Transfer',
    ];

    public const STATUSES = [
        'Pending_Approval' => 'Pending Approval',
        'Approved' => 'Approved',
        'Completed' => 'Completed',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_paid_amount' => 'decimal:2',
            'non_refundable_forfeited' => 'decimal:2',
            'admin_fee_deducted' => 'decimal:2',
            'net_refundable_or_transfer_amount' => 'decimal:2',
            'processed_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'project_reservation_id');
    }

    public function newCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'new_customer_id');
    }

    public function newReservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'new_reservation_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }
}
