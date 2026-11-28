<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EasyPaymentSchedule extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'down_payment_pct' => 'decimal:2',
            'interest_rate_pct' => 'decimal:2',
            'delay_interest_rate_pct' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'down_payment_amount' => 'decimal:2',
            'principal_amount' => 'decimal:2',
            'total_interest' => 'decimal:2',
            'monthly_rental' => 'decimal:2',
            'start_date' => 'date',
            'year_1_principal' => 'decimal:2',
            'year_1_interest' => 'decimal:2',
            'year_2_principal' => 'decimal:2',
            'year_2_interest' => 'decimal:2',
            'year_3_principal' => 'decimal:2',
            'year_3_interest' => 'decimal:2',
            'year_4_principal' => 'decimal:2',
            'year_4_interest' => 'decimal:2',
            'year_5_principal' => 'decimal:2',
            'year_5_interest' => 'decimal:2',
        ];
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

    public function repaymentEntries(): HasMany
    {
        return $this->hasMany(LoanRepaymentEntry::class, 'easy_payment_schedule_id')
            ->orderBy('instalment_number');
    }

    public function recoveryLogs(): HasMany
    {
        return $this->hasMany(RecoveryLog::class, 'easy_payment_schedule_id')->latest('id');
    }

    public function getAgreedValueAttribute(): float
    {
        return round((float) $this->principal_amount + (float) $this->total_interest, 2);
    }

    public function getPaidCapitalAttribute(): float
    {
        return round((float) $this->repaymentEntries()->sum('capital_paid'), 2);
    }

    public function getPaidInterestAttribute(): float
    {
        return round((float) $this->repaymentEntries()->sum('interest_paid'), 2);
    }

    public function getPaidDelayInterestAttribute(): float
    {
        return round((float) $this->repaymentEntries()->sum('delay_interest_paid'), 2);
    }

    public function getTotalPaidAttribute(): float
    {
        return round((float) $this->repaymentEntries()->sum('total_paid'), 2);
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return max(0.0, round(
            ($this->agreed_value - ($this->paid_capital + $this->paid_interest)),
            2
        ));
    }

    public function getDisplayLabelAttribute(): string
    {
        $loanNo = $this->loan_number ?: ('LN-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT));
        $customer = $this->reservation?->customer_name ?? 'Customer';

        return "{$loanNo} - {$customer}";
    }
}
