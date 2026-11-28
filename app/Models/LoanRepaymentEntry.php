<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class LoanRepaymentEntry extends Model
{
    use HasFactory, LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'instalment_number' => 'integer',
            'scheduled_rental' => 'decimal:2',
            'scheduled_capital' => 'decimal:2',
            'scheduled_interest' => 'decimal:2',
            'due_date' => 'date',
            'paid_date' => 'date',
            'delay_days' => 'integer',
            'delay_interest_charged' => 'decimal:2',
            'delay_interest_paid' => 'decimal:2',
            'capital_paid' => 'decimal:2',
            'interest_paid' => 'decimal:2',
            'total_paid' => 'decimal:2',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(EasyPaymentSchedule::class, 'easy_payment_schedule_id');
    }

    public function loanAccount(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'loan_account_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
