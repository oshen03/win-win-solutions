<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class BrokerageCommission extends Model
{
    use HasFactory, LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'deal_value' => 'decimal:2',
            'commission_rate_pct' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'company_share' => 'decimal:2',
            'agent_share' => 'decimal:2',
            'paid_at' => 'date',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(BrokerageProperty::class, 'property_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(BrokerageLead::class, 'lead_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_user_id');
    }

    public function payoutSplits(): HasMany
    {
        return $this->hasMany(CommissionPayoutSplit::class, 'brokerage_commission_id');
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'brokerage_commission_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
