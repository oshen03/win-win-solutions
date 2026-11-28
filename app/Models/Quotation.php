<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Quotation extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const VERTICALS = [
        'Residential_Construction' => 'Residential Construction & Architecture',
        'Land_Development_Contract' => 'Land Development & Road Contracting',
        'Solar_Engineering' => 'Solar & Electrical Engineering',
        'Digital_Services' => 'Digital & Growth Services',
    ];

    public const STATUSES = [
        'Draft' => 'Draft',
        'Sent' => 'Sent to Client',
        'Approved' => 'Client Approved',
        'Rejected' => 'Rejected',
        'Converted' => 'Converted to Contract',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'quotation_date' => 'date',
            'valid_until_date' => 'date',
            'subtotal' => 'decimal:2',
            'margin_pct' => 'decimal:2',
            'margin_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'apply_sscl' => 'boolean',
            'sscl_pct' => 'decimal:2',
            'sscl_amount' => 'decimal:2',
            'apply_vat' => 'boolean',
            'vat_pct' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Quotation $quotation): void {
            $settings = app(SystemSettingsService::class);
            if (empty($quotation->quotation_no)) {
                $quotation->quotation_no = self::generateNextNo();
            }
            if (empty($quotation->quotation_date)) {
                $quotation->quotation_date = now()->toDateString();
            }
            if ($quotation->sscl_pct === null) {
                $quotation->sscl_pct = $settings->getFloat('sscl_rate_pct', 2.5);
            }
            if ($quotation->vat_pct === null) {
                $quotation->vat_pct = $settings->getFloat('vat_rate_pct', 18.0);
            }
        });
    }

    public static function generateNextNo(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_quotation', 'QUO-');
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('%s%05d', $prefix, $seq);
            $seq++;
        } while (self::withTrashed()->where('quotation_no', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'site_district_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function serviceContract(): HasOne
    {
        return $this->hasOne(ServiceContract::class);
    }
}
