<?php

namespace App\Models;

use App\Services\EasyPaymentCalculator;
use App\Services\ReservationPricingCalculator;
use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ProjectReservation extends Model
{
    use HasFactory, LogsActivity;

    public const PURCHASE_MODES = [
        'Outright' => 'Outright Settlement',
        'Easy_Payment' => 'Easy Payment (In-House Loan)',
        'Bank_Loan' => 'Bank Loan',
    ];

    public const STATUSES = [
        'Booked_Pending_Advance' => 'Booked - Pending Advance',
        'Advance_Paid' => 'Advance Paid',
        'Pending' => 'Pending',
        'Confirmed' => 'Confirmed (Down Payment Done)',
        'Settled' => 'Settled (Fully Paid)',
        'Cancelled' => 'Cancelled',
        'Resold' => 'Resold / Transferred',
    ];

    public const DISCOUNT_APPROVAL_STATUSES = [
        'Not_Required' => 'Not Required',
        'Pending' => 'Pending Director Approval',
        'Approved' => 'Approved',
        'Rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'extent_pcs' => 'decimal:4',
            'land_extent' => 'decimal:4',
            'perch_price' => 'decimal:2',
            'la_tax_pct' => 'decimal:2',
            'vat_pct' => 'decimal:2',
            'other_tax' => 'decimal:2',
            'gross_selling_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'net_selling_price' => 'decimal:2',
            'down_payment_pct' => 'decimal:2',
            'non_refundable_deposit' => 'decimal:2',
            'minimum_down_payment' => 'decimal:2',
            'down_payment_paid' => 'decimal:2',
            'current_payment' => 'decimal:2',
            'reservation_date' => 'date',
            'down_payment_due_date' => 'date',
            'full_payment_due_date' => 'date',
            'discount_approved_at' => 'datetime',
            'agreement_signed_at' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected static function booted(): void
    {
        static::saving(function (ProjectReservation $reservation): void {
            $isSalesContract = ! empty($reservation->lot_id)
                || ! empty($reservation->reservation_code)
                || ! empty($reservation->customer_id)
                || ! empty($reservation->customer_name)
                || ! empty($reservation->purchase_mode);

            if (! $isSalesContract) {
                return;
            }

            $settings = app(SystemSettingsService::class);

            if (empty($reservation->reservation_type)) {
                $reservation->reservation_type = 'Sales';
            }

            if (empty($reservation->reservation_code)) {
                $reservation->reservation_code = self::generateNextCode($reservation->project_id);
            }

            if (empty($reservation->reservation_date)) {
                $reservation->reservation_date = now()->toDateString();
            }

            if (empty($reservation->down_payment_due_date)) {
                $validityDays = max(1, $settings->getInt('reservation_validity_days', 14));
                $reservation->down_payment_due_date = \Carbon\Carbon::parse($reservation->reservation_date)
                    ->addDays($validityDays)
                    ->toDateString();
            }

            if (empty($reservation->status)) {
                $reservation->status = 'Booked_Pending_Advance';
            }

            // Keep buyer snapshot synchronized with linked CRM Customer
            if ($reservation->customer_id && ($reservation->isDirty('customer_id') || empty($reservation->customer_name))) {
                if ($customer = Customer::find($reservation->customer_id)) {
                    $reservation->customer_name = $customer->full_name;
                    $reservation->customer_nic = $customer->nic_or_passport;
                    $reservation->customer_phone = $customer->phone_primary;
                    $reservation->customer_email = $customer->email;
                    $reservation->customer_address = $customer->permanent_address;
                }
            }

            if ($reservation->la_tax_pct === null) {
                $reservation->la_tax_pct = $settings->getFloat('local_authority_tax_pct', 1.0);
            }

            if ($reservation->vat_pct === null) {
                $reservation->vat_pct = $settings->getFloat('vat_rate_pct', 18.0);
            }

            if ($reservation->down_payment_pct === null) {
                $reservation->down_payment_pct = $settings->getFloat('default_down_payment_pct', 30.0);
            }

            // Recompute taxes, gross/net selling price, and minimum down payment when pricing data is present
            if ((float) $reservation->land_extent > 0 || (float) $reservation->perch_price > 0) {
                $calc = ReservationPricingCalculator::calculate(
                    $reservation->land_extent,
                    $reservation->perch_price,
                    $reservation->la_tax_pct,
                    $reservation->vat_pct,
                    $reservation->other_tax ?? 0,
                    $reservation->discount_amount ?? 0,
                    $reservation->down_payment_pct
                );

                $reservation->gross_selling_price = $calc['gross_selling_price'];
                $reservation->net_selling_price = $calc['net_selling_price'];
                $reservation->minimum_down_payment = $calc['minimum_down_payment'];
            }

            foreach ([
                'extent_pcs',
                'land_extent',
                'perch_price',
                'la_tax_pct',
                'vat_pct',
                'other_tax',
                'gross_selling_price',
                'discount_amount',
                'net_selling_price',
                'down_payment_pct',
                'non_refundable_deposit',
                'minimum_down_payment',
                'down_payment_paid',
                'current_payment',
            ] as $decimalField) {
                if ($reservation->{$decimalField} === null) {
                    $reservation->{$decimalField} = 0;
                }
            }

            // Synchronize current_payment <-> down_payment_paid
            if ($reservation->isDirty('current_payment') && ! $reservation->isDirty('down_payment_paid')) {
                $reservation->down_payment_paid = (float) $reservation->current_payment;
            } elseif ($reservation->isDirty('down_payment_paid') || ((float) $reservation->current_payment === 0.0 && (float) $reservation->down_payment_paid > 0.0)) {
                $reservation->current_payment = (float) $reservation->down_payment_paid;
            }

            // Discount governance workflow
            if ((float) $reservation->discount_amount > 0) {
                if (
                    empty($reservation->discount_approval_status)
                    || $reservation->discount_approval_status === 'Not_Required'
                    || ($reservation->isDirty('discount_amount') && ! $reservation->isDirty('discount_approval_status'))
                ) {
                    $reservation->discount_approval_status = 'Pending';
                    $reservation->discount_approved_by_id = null;
                    $reservation->discount_approved_at = null;
                }
            } else {
                $reservation->discount_approval_status = 'Not_Required';
            }

            // Enforce approval gate: block Confirmed / Settled while discount is Pending or Rejected
            if (
                in_array($reservation->status, ['Confirmed', 'Settled'], true)
                && (float) $reservation->discount_amount > 0
                && in_array($reservation->discount_approval_status, ['Pending', 'Rejected'], true)
            ) {
                throw new \DomainException(
                    "Reservation {$reservation->reservation_code} cannot be marked {$reservation->status} while a discount of Rs. "
                    . number_format((float) $reservation->discount_amount, 2)
                    . " is {$reservation->discount_approval_status}."
                );
            }

            if (empty($reservation->agreement_no) && in_array($reservation->status, ['Confirmed', 'Settled'], true)) {
                $reservation->agreement_no = 'AGR-' . $reservation->reservation_code;
            }
        });

        static::saved(function (ProjectReservation $reservation): void {
            if (empty($reservation->reservation_code)) {
                return;
            }

            if ($reservation->lot_id && $lot = $reservation->lot) {
                if ($reservation->status === 'Settled') {
                    $lot->status = 'Sold';
                    $lot->sold_date = $lot->sold_date ?? now()->toDateString();
                } elseif (in_array($reservation->status, ['Cancelled', 'Resold'], true)) {
                    if ($reservation->status === 'Cancelled') {
                        $lot->status = 'Available';
                        $lot->reservation_date = null;
                        $lot->sold_date = null;
                    }
                } elseif (in_array($reservation->status, ['Booked_Pending_Advance', 'Advance_Paid', 'Pending', 'Confirmed'], true)) {
                    $lot->status = 'Reserved';
                    $lot->reservation_date = $reservation->reservation_date?->toDateString() ?? now()->toDateString();
                }

                $lot->sales_method = match ($reservation->purchase_mode) {
                    'Easy_Payment' => 'Easy Payment',
                    'Bank_Loan' => 'Bank Loan',
                    'Outright' => 'Outright',
                    default => $lot->sales_method,
                };
                $lot->buyer_name = $reservation->customer_name ?: $lot->buyer_name;
                $lot->buyer_phone = $reservation->customer_phone ?: $lot->buyer_phone;
                $lot->buyer_nic = $reservation->customer_nic ?: $lot->buyer_nic;
                $lot->saveQuietly();
            }

            if (
                $reservation->purchase_mode === 'Easy_Payment'
                && in_array($reservation->status, ['Confirmed', 'Settled'], true)
                && (float) $reservation->net_selling_price > 0
                && ! EasyPaymentSchedule::where('reservation_id', $reservation->id)->exists()
            ) {
                EasyPaymentCalculator::initializeLoanAccountForReservation($reservation);
            }
        });
    }

    public static function generateNextCode(?int $projectId = null): string
    {
        $prefix = 'HED';
        if ($projectId) {
            $project = Project::find($projectId);
            if ($project && ! empty($project->name)) {
                $letters = strtoupper(preg_replace('/[^A-Za-z]/', '', $project->name));
                if (strlen($letters) >= 3) {
                    $prefix = substr($letters, 0, 3);
                }
            }
        } else {
            $configuredPrefix = (string) app(SystemSettingsService::class)->get('prefix_reservation', 'RES-');
            $cleanConfigured = strtoupper(preg_replace('/[^A-Za-z]/', '', $configuredPrefix));
            if ($cleanConfigured !== '') {
                $prefix = $cleanConfigured;
            }
        }

        $nextSeq = (int) (self::whereNotNull('reservation_code')->count()) + 466;
        do {
            $candidate = sprintf('%s%05d', $prefix, $nextSeq);
            $nextSeq++;
        } while (self::where('reservation_code', $candidate)->exists());

        return $candidate;
    }

    public function scopeSalesContracts(Builder $query): Builder
    {
        return $query->whereNotNull('reservation_code');
    }

    public function scopeLandReservations(Builder $query): Builder
    {
        return $query->whereNull('reservation_code');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(ProjectLot::class, 'lot_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function salesOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_officer_id');
    }

    public function discountApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discount_approved_by_id');
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'project_reservation_id');
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(ReservationCancellation::class, 'project_reservation_id');
    }

    public function recoveryLogs(): HasMany
    {
        return $this->hasMany(RecoveryLog::class, 'project_reservation_id');
    }

    public function customerLetters(): HasMany
    {
        return $this->hasMany(CustomerLetter::class, 'reservation_id');
    }

    public function deedTransfer(): HasOne
    {
        return $this->hasOne(DeedTransfer::class, 'reservation_id');
    }

    public function easyPaymentSchedule(): HasOne
    {
        return $this->hasOne(EasyPaymentSchedule::class, 'reservation_id');
    }

    public function repaymentEntries(): HasMany
    {
        return $this->hasMany(LoanRepaymentEntry::class, 'loan_account_id');
    }

    public function loanInstalments(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(
            LoanRepaymentEntry::class,
            EasyPaymentSchedule::class,
            'reservation_id',
            'easy_payment_schedule_id',
            'id',
            'id'
        );
    }

    /**
     * Effective total paid derived from posted official receipts (with legacy fallback).
     */
    public function getTotalPaidEffectiveAttribute(): float
    {
        $postedReceipts = (float) $this->paymentReceipts()
            ->where('status', 'Posted')
            ->sum('amount');

        if ($postedReceipts > 0) {
            return round($postedReceipts, 2);
        }

        return round((float) max((float) $this->current_payment, (float) $this->down_payment_paid), 2);
    }

    public function getBalanceRemainingAttribute(): float
    {
        return round(max(0.0, (float) $this->net_selling_price - $this->total_paid_effective), 2);
    }

    public function isBookingExpired(): bool
    {
        return $this->status === 'Booked_Pending_Advance'
            && $this->down_payment_due_date !== null
            && $this->down_payment_due_date->isPast();
    }

    /**
     * Structured 6-step sale journey for the Sale File progress tracker.
     *
     * @return list<array{label: string, state: string, hint: string}>
     */
    public function getJourneyStepsAttribute(): array
    {
        $status = (string) $this->status;
        $paid = $this->total_paid_effective;
        $minDp = (float) $this->minimum_down_payment;
        $hasAgreement = $this->agreement_signed_at !== null;
        $deed = $this->deedTransfer;
        $hasDeed = $deed !== null;
        $deedHandedOver = $hasDeed && $deed->issued_date !== null;

        $isCancelledOrResold = in_array($status, ['Cancelled', 'Resold'], true);
        $advanceDone = $paid > 0 || in_array($status, ['Advance_Paid', 'Confirmed', 'Settled'], true);
        $dpDone = in_array($status, ['Confirmed', 'Settled'], true) || ($minDp > 0 && $paid >= $minDp);
        $settled = $status === 'Settled';

        $steps = [
            [
                'label' => 'Booked',
                'done' => true,
                'hint' => $this->reservation_date?->format('d M Y') ?? 'Created',
            ],
            [
                'label' => 'Advance Paid',
                'done' => $advanceDone,
                'hint' => $advanceDone
                    ? 'Rs. ' . number_format($paid, 0)
                    : ($this->down_payment_due_date ? 'Hold until ' . $this->down_payment_due_date->format('d M') : 'Pending'),
            ],
            [
                'label' => 'Down Payment',
                'done' => $dpDone,
                'hint' => $dpDone ? 'Completed' : 'Min Rs. ' . number_format($minDp, 0),
            ],
            [
                'label' => 'Agreement',
                'done' => $hasAgreement,
                'hint' => $hasAgreement ? 'Signed ' . $this->agreement_signed_at->format('d M Y') : 'Ready to sign',
            ],
            [
                'label' => 'Settled',
                'done' => $settled,
                'hint' => $settled ? 'Paid in full' : 'Bal Rs. ' . number_format($this->balance_remaining, 0),
            ],
            [
                'label' => 'Deed Handover',
                'done' => $deedHandedOver,
                'hint' => $deedHandedOver ? 'Handed over' : ($hasDeed ? 'In progress' : 'After settlement'),
            ],
        ];

        $currentAssigned = false;
        $formatted = [];
        foreach ($steps as $step) {
            if ($isCancelledOrResold) {
                $state = $step['done'] ? 'done' : 'upcoming';
            } elseif ($step['done']) {
                $state = 'done';
            } elseif (! $currentAssigned) {
                $state = 'current';
                $currentAssigned = true;
            } else {
                $state = 'upcoming';
            }

            $formatted[] = [
                'label' => $step['label'],
                'state' => $state,
                'hint' => $step['hint'],
            ];
        }

        return $formatted;
    }
}
