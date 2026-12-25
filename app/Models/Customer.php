<?php

namespace App\Models;

use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Customer extends Model
{
    use HasApiTokens, HasFactory, LogsActivity, SoftDeletes;

    public const TITLES = [
        'Mr' => 'Mr.',
        'Mrs' => 'Mrs.',
        'Ms' => 'Ms.',
        'Dr' => 'Dr.',
        'Rev' => 'Rev.',
        'Company' => 'Company / Corporate',
    ];

    public const GENDERS = [
        'Male' => 'Male',
        'Female' => 'Female',
        'Other' => 'Other',
    ];

    public const CO_BUYER_RELATIONSHIPS = [
        'Spouse' => 'Spouse',
        'Father' => 'Father',
        'Mother' => 'Mother',
        'Son' => 'Son',
        'Daughter' => 'Daughter',
        'Brother' => 'Brother',
        'Sister' => 'Sister',
        'Business Partner' => 'Business Partner',
        'Joint Investor' => 'Joint Investor',
        'Relative' => 'Relative',
        'Other' => 'Other',
    ];

    public const CUSTOMER_TYPES = [
        'Individual' => 'Individual',
        'Corporate' => 'Corporate Entity',
        'Overseas_Sri_Lankan' => 'Overseas Sri Lankan (Expat)',
    ];

    public const LEAD_SOURCES = [
        'Website' => 'Website Portal',
        'Facebook' => 'Facebook / Meta Ads',
        'Walk_In' => 'Branch Walk-In',
        'Referral' => 'Client Referral',
        'ikman_lk' => 'ikman.lk',
        'Field_Officer' => 'Field Sales Officer',
    ];

    public const STATUSES = [
        'Prospect' => 'Prospect',
        'Active_Buyer' => 'Active Buyer',
        'Completed' => 'Completed',
        'Blacklisted' => 'Blacklisted',
    ];

    protected $guarded = ['id'];

    protected $hidden = ['portal_password'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'monthly_income' => 'decimal:2',
            'portal_enabled' => 'boolean',
            'portal_last_login_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Customer $customer): void {
            if (empty($customer->customer_code)) {
                $customer->customer_code = self::generateNextCode();
            }
        });
    }

    public static function generateNextCode(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_customer', 'CUS-');
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('%s%04d', $prefix, $seq);
            $seq++;
        } while (self::withTrashed()->where('customer_code', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(BrokerageLead::class, 'customer_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(ProjectReservation::class, 'customer_id');
    }

    public function letters(): HasMany
    {
        return $this->hasMany(CustomerLetter::class, 'customer_id');
    }

    public function deedTransfers(): HasMany
    {
        return $this->hasMany(DeedTransfer::class, 'customer_id');
    }

    public function easyPaymentSchedules(): HasMany
    {
        return $this->hasMany(EasyPaymentSchedule::class, 'customer_id');
    }

    public function serviceContracts(): HasMany
    {
        return $this->hasMany(ServiceContract::class, 'customer_id');
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'customer_id');
    }

    public function getHasKycDocumentsAttribute(): bool
    {
        return ! empty($this->nic_front_path) || ! empty($this->nic_back_path) || ! empty($this->billing_proof_path);
    }
}
