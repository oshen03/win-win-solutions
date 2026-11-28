<?php

namespace App\Models;

use App\Services\EasyPaymentCalculator;
use App\Services\ReservationPricingCalculator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectReservation extends Model
{
    use HasFactory;

    public const PURCHASE_MODES = [
        'Outright' => 'Outright Settlement',
        'Easy_Payment' => 'Easy Payment (In-House Loan)',
        'Bank_Loan' => 'Bank Loan',
    ];

    public const STATUSES = [
        'Pending' => 'Pending',
        'Confirmed' => 'Confirmed',
        'Settled' => 'Settled',
        'Cancelled' => 'Cancelled',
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
            'reservation_date' => 'date',
            'down_payment_due_date' => 'date',
            'full_payment_due_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ProjectReservation $reservation): void {
            $isSalesContract = ! empty($reservation->lot_id)
                || ! empty($reservation->reservation_code)
                || ! empty($reservation->customer_name)
                || ! empty($reservation->purchase_mode);

            if (! $isSalesContract) {
                return;
            }

            if (empty($reservation->reservation_type)) {
                $reservation->reservation_type = 'Sales';
            }

            if (empty($reservation->reservation_code)) {
                $reservation->reservation_code = self::generateNextCode($reservation->project_id);
            }

            if (empty($reservation->reservation_date)) {
                $reservation->reservation_date = now()->toDateString();
            }

            // Recompute taxes, gross/net selling price, and minimum down payment when pricing data is present
            if ((float) $reservation->land_extent > 0 || (float) $reservation->perch_price > 0) {
                $calc = ReservationPricingCalculator::calculate(
                    $reservation->land_extent,
                    $reservation->perch_price,
                    $reservation->la_tax_pct ?? 0,
                    $reservation->vat_pct ?? 15,
                    $reservation->other_tax ?? 0,
                    $reservation->discount_amount ?? 0,
                    $reservation->down_payment_pct ?? 30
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
            ] as $decimalField) {
                if ($reservation->{$decimalField} === null) {
                    $reservation->{$decimalField} = 0;
                }
            }
        });

        static::saved(function (ProjectReservation $reservation): void {
            if (empty($reservation->reservation_code)) {
                return;
            }

            // Sync Lot status when linked to a subdivided lot
            if ($reservation->lot_id && $lot = $reservation->lot) {
                if ($reservation->status === 'Settled') {
                    $lot->status = 'Sold';
                    $lot->sold_date = $lot->sold_date ?? now()->toDateString();
                } elseif ($reservation->status === 'Cancelled') {
                    $lot->status = 'Available';
                    $lot->reservation_date = null;
                    $lot->sold_date = null;
                } elseif (in_array($reservation->status, ['Pending', 'Confirmed'], true)) {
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

            // Initialize EP loan schedule automatically for active Easy Payment contracts
            if (
                $reservation->purchase_mode === 'Easy_Payment'
                && in_array($reservation->status, ['Confirmed', 'Settled'], true)
                && (float) $reservation->net_selling_price > 0
                && ! EasyPaymentSchedule::where('reservation_id', $reservation->id)->exists()
            ) {
                EasyPaymentCalculator::initializeLoanAccountForReservation($reservation);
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
            ] as $decimalField) {
                if ($reservation->{$decimalField} === null) {
                    $reservation->{$decimalField} = 0;
                }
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

    public function salesOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_officer_id');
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
}
