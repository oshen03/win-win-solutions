<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RecoveryLog extends Model
{
    use HasFactory, LogsActivity;

    public const CONTACT_METHODS = [
        'Call' => 'Phone Call',
        'WhatsApp' => 'WhatsApp Message',
        'Site_Visit' => 'Field / Site Visit',
        'SMS' => 'SMS Notice',
        'Office_Visit' => 'Customer Office Visit',
    ];

    public const OUTCOMES = [
        'Promised_To_Pay' => 'Promised to Pay',
        'No_Answer' => 'No Answer / Unreachable',
        'Disputed' => 'Account Disputed',
        'Refused' => 'Refused to Pay',
        'Partial_Paid' => 'Partial Payment Committed',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'promised_amount' => 'decimal:2',
            'promised_date' => 'date',
            'next_follow_up_date' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(EasyPaymentSchedule::class, 'easy_payment_schedule_id');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'project_reservation_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by_id');
    }
}
