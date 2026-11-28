<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class DeedTransfer extends Model
{
    use HasFactory, LogsActivity;

    public const HANDOVER_METHODS = [
        'Hand_Delivery' => 'Hand Delivery',
        'Registered_Post' => 'Registered Post',
        'Call_Collection' => 'Call & Collection',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'instruction_received_date' => 'date',
            'stamp_payable_amount' => 'decimal:2',
            'stamp_paid_amount' => 'decimal:2',
            'stamp_request_date' => 'date',
            'stamp_paid_date' => 'date',
            'deed_date' => 'date',
            'lr_submission_date' => 'date',
            'lr_registered_date' => 'date',
            'handover_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (DeedTransfer $deedTransfer): void {
            if (empty($deedTransfer->customer_id) && $deedTransfer->reservation_id) {
                $deedTransfer->customer_id = ProjectReservation::query()
                    ->whereKey($deedTransfer->reservation_id)
                    ->value('customer_id');
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(ProjectLot::class, 'lot_id');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'reservation_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function registeredByStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_staff_id');
    }

    public function issuedByStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_staff_id');
    }
}
