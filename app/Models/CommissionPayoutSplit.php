<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class CommissionPayoutSplit extends Model
{
    use HasFactory, LogsActivity;

    public const RECIPIENT_TYPES = [
        'Company' => 'Company Retained Share',
        'Listing_Officer' => 'Listing Officer',
        'Closing_Officer' => 'Closing Officer',
        'Introducer' => 'External Introducer',
    ];

    public const STATUSES = [
        'Pending' => 'Pending',
        'Approved' => 'Approved',
        'Paid' => 'Paid',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'split_pct' => 'decimal:2',
            'payout_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function commission(): BelongsTo
    {
        return $this->belongsTo(BrokerageCommission::class, 'brokerage_commission_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
