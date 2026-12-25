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

class StaffProfile extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const TITLES = [
        'Mr' => 'Mr.',
        'Mrs' => 'Mrs.',
        'Ms' => 'Ms.',
        'Dr' => 'Dr.',
    ];

    public const GENDERS = [
        'Male' => 'Male',
        'Female' => 'Female',
        'Other' => 'Other',
    ];

    public const MARITAL_STATUSES = [
        'Single' => 'Single',
        'Married' => 'Married',
        'Divorced' => 'Divorced',
        'Widowed' => 'Widowed',
        'Separated' => 'Separated',
    ];

    public const EMERGENCY_RELATIONSHIPS = [
        'Spouse' => 'Spouse',
        'Father' => 'Father',
        'Mother' => 'Mother',
        'Brother' => 'Brother',
        'Sister' => 'Sister',
        'Son' => 'Son',
        'Daughter' => 'Daughter',
        'Guardian' => 'Guardian',
        'Relative' => 'Relative',
        'Friend' => 'Friend',
        'Other' => 'Other',
    ];

    public const DEPARTMENTS = [
        'Executive_Directors' => 'Executive Directors',
        'Real_Estate_Sales' => 'Real Estate & Brokerage Sales',
        'Land_Development' => 'Land Development & Planning',
        'Construction_Engineering' => 'Construction & Solar Engineering',
        'Accounts_Finance' => 'Accounts & Cashiering',
        'Legal' => 'Legal & Deed Registry',
        'Administration' => 'Administration & HR',
        'Digital_IT' => 'Digital & IT Systems',
        'Site_Operations' => 'Site Operations & Watchers',
    ];

    public const EMPLOYMENT_TYPES = [
        'Permanent' => 'Permanent',
        'Probation' => 'Probation',
        'Contract' => 'Fixed-Term Contract',
        'Commission_Only' => 'Commission Only',
        'Casual' => 'Casual / Daily Paid',
    ];

    public const STATUSES = [
        'Active' => 'Active',
        'On_Leave' => 'On Leave',
        'Suspended' => 'Suspended',
        'Resigned' => 'Resigned',
        'Terminated' => 'Terminated',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joined_date' => 'date',
            'confirmation_date' => 'date',
            'resigned_date' => 'date',
            'is_epf_etf_eligible' => 'boolean',
            'basic_salary' => 'decimal:2',
            'fuel_allowance' => 'decimal:2',
            'travelling_allowance' => 'decimal:2',
            'phone_allowance' => 'decimal:2',
            'other_allowance' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (StaffProfile $staff): void {
            if (empty($staff->employee_code)) {
                $staff->employee_code = self::generateNextCode();
            }
            if (empty($staff->joined_date)) {
                $staff->joined_date = now()->toDateString();
            }
        });
    }

    public static function generateNextCode(): string
    {
        $prefix = (string) app(SystemSettingsService::class)->get('prefix_staff', 'EMP-');
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('%s%04d', $prefix, $seq);
            $seq++;
        } while (self::withTrashed()->where('employee_code', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function getFixedAllowancesTotalAttribute(): float
    {
        return round(
            (float) $this->fuel_allowance
            + (float) $this->travelling_allowance
            + (float) $this->phone_allowance
            + (float) $this->other_allowance,
            2
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function reportingManager(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reporting_manager_id');
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(StaffLeave::class)->latest('start_date');
    }

    public function salaryAdvances(): HasMany
    {
        return $this->hasMany(StaffSalaryAdvance::class)->latest('advance_date');
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class)->latest('id');
    }

    public function salesTargets(): HasMany
    {
        return $this->hasMany(StaffSalesTarget::class)->orderByDesc('target_month');
    }
}
