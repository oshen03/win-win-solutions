<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ServiceContract extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const STATUSES = [
        'Mobilizing' => 'Mobilizing',
        'In_Progress' => 'In Progress',
        'On_Hold' => 'On Hold',
        'Handed_Over' => 'Handed Over',
        'Defects_Liability' => 'Defects Liability Period',
        'Completed' => 'Completed',
        'Terminated' => 'Terminated',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'contract_value' => 'decimal:2',
            'approved_variations_total' => 'decimal:2',
            'retention_pct' => 'decimal:2',
            'mobilization_advance_pct' => 'decimal:2',
            'total_invoiced' => 'decimal:2',
            'total_collected' => 'decimal:2',
            'progress_pct' => 'decimal:2',
            'start_date' => 'date',
            'expected_completion_date' => 'date',
            'actual_completion_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ServiceContract $contract): void {
            if (empty($contract->contract_no)) {
                $contract->contract_no = self::generateNextNo();
            }
        });
    }

    public static function generateNextNo(): string
    {
        $seq = (int) self::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('JOB-%05d', $seq);
            $seq++;
        } while (self::withTrashed()->where('contract_no', $candidate)->exists());

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function siteEngineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'site_engineer_id');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ContractMilestone::class)->orderBy('sort_order');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ContractVariation::class)->latest('id');
    }

    public function dailySiteLogs(): HasMany
    {
        return $this->hasMany(DailySiteLog::class)->latest('log_date');
    }

    public function materialRequisitions(): HasMany
    {
        return $this->hasMany(MaterialRequisition::class)->latest('id');
    }

    public function subcontractorClaims(): HasMany
    {
        return $this->hasMany(SubcontractorClaim::class)->latest('id');
    }

    public function solarInstallation(): HasOne
    {
        return $this->hasOne(SolarInstallation::class);
    }

    public function expenseVouchers(): HasMany
    {
        return $this->hasMany(ExpenseVoucher::class, 'service_contract_id');
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'service_contract_id');
    }

    public function regulatoryApprovals(): MorphMany
    {
        return $this->morphMany(RegulatoryApproval::class, 'approvable');
    }
}
