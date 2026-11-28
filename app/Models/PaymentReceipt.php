<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PaymentReceipt extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const RECEIPT_TYPES = [
        'Reservation_Deposit' => 'Reservation Deposit',
        'Outright_Settlement' => 'Outright Settlement',
        'EP_Rental' => 'Easy Payment Rental',
        'Contract_Milestone' => 'Construction / Contract Milestone',
        'Brokerage_Commission' => 'Brokerage Commission',
        'Legal_Survey_Fee' => 'Legal & Survey Fee',
        'Other' => 'Other Income',
    ];

    public const PAYMENT_METHODS = [
        'Cash' => 'Cash',
        'Bank_Transfer' => 'Bank Transfer / Slip',
        'Cheque' => 'Cheque / Post-Dated Cheque',
        'Card' => 'Card / POS',
    ];

    public const STATUSES = [
        'Posted' => 'Posted',
        'Pending_Clearance' => 'Pending Cheque Clearance',
        'Reversed' => 'Reversed / Bounced',
        'Cancelled' => 'Cancelled',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'receipt_date' => 'date',
            'amount' => 'decimal:2',
            'stamp_duty_applicable' => 'boolean',
            'stamp_duty_fee' => 'decimal:2',
            'reversal_snapshot_json' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PaymentReceipt $receipt): void {
            $settings = app(SystemSettingsService::class);

            if (empty($receipt->receipt_no)) {
                $receipt->receipt_no = self::generateNextNo();
            }

            if (empty($receipt->receipt_date)) {
                $receipt->receipt_date = now()->toDateString();
            }

            $threshold = $settings->getFloat('receipt_stamp_threshold', 25000.0);
            $fee = $settings->getFloat('receipt_stamp_fee', 25.0);
            $amount = (float) $receipt->amount;

            if ($receipt->stamp_duty_applicable === null || $amount >= $threshold) {
                $receipt->stamp_duty_applicable = $amount >= $threshold;
            }
            if ((float) $receipt->stamp_duty_fee === 0.0 && $receipt->stamp_duty_applicable) {
                $receipt->stamp_duty_fee = $fee;
            }
        });
    }

    public static function generateNextNo(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_receipt', 'RCP-');
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('%s%05d', $prefix, $seq);
            $seq++;
        } while (self::withTrashed()->where('receipt_no', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProjectReservation::class, 'project_reservation_id');
    }

    public function brokerageCommission(): BelongsTo
    {
        return $this->belongsTo(BrokerageCommission::class, 'brokerage_commission_id');
    }

    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class, 'service_contract_id');
    }

    public function contractMilestone(): BelongsTo
    {
        return $this->belongsTo(ContractMilestone::class, 'contract_milestone_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_id');
    }

    public function reversedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reversed_by_id');
    }

    public function cheques(): HasMany
    {
        return $this->hasMany(ChequeRegister::class, 'payment_receipt_id');
    }
}
