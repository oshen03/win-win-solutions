<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ChequeRegister extends Model
{
    use HasFactory, LogsActivity;

    public const STATUSES = [
        'Received' => 'Received (In Safe / PD)',
        'Deposited' => 'Deposited to Bank',
        'Cleared' => 'Cleared & Realized',
        'Bounced' => 'Bounced / Returned',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'cheque_date' => 'date',
            'deposit_date' => 'date',
            'cleared_date' => 'date',
            'bounced_date' => 'date',
            'amount' => 'decimal:2',
            'bank_charges' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function paymentReceipt(): BelongsTo
    {
        return $this->belongsTo(PaymentReceipt::class, 'payment_receipt_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by_id');
    }
}
