<?php

namespace App\Models;

use App\Services\LandExtentConverter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory, LogsActivity, SoftDeletes, InteractsWithMedia;

    public const STAGES = [
        'Land_Found' => '1. Land Found',
        'Feasibility' => '2. Feasibility',
        'Approval' => '3. Approval',
        'Buying_Land' => '4. Buy the Land',
        'Developing' => '5. Develop',
        'Selling' => '6. Sell Lots',
        'Closed' => '7. Close',
    ];

    public static function stageFromLegacyStatus(?string $status): string
    {
        return match ($status) {
            'Feasibility_Pending' => 'Feasibility',
            'Pending Approval' => 'Approval',
            'Approved' => 'Buying_Land',
            'In Development' => 'Developing',
            'Selling' => 'Selling',
            'Completed', 'Archived' => 'Closed',
            default => 'Land_Found',
        };
    }

    public static function legacyStatusForStage(string $stage): string
    {
        return match ($stage) {
            'Feasibility' => 'Feasibility_Pending',
            'Approval' => 'Pending Approval',
            'Buying_Land' => 'Approved',
            'Developing' => 'In Development',
            'Selling' => 'Selling',
            'Closed' => 'Completed',
            default => 'Draft',
        };
    }

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date_of_purchase' => 'date',
            'selling_starts_on' => 'date',
            'selling_start_date' => 'date',
            'introduced_date' => 'date',
            'drawn_date' => 'date',
            'attest_date' => 'date',
            'assistant_manager_approved_at' => 'datetime',
            'accounts_manager_approved_at' => 'datetime',
            'branch_manager_approved_at' => 'datetime',
            'director_approved_at' => 'datetime',
            'acs' => 'decimal:4',
            'rds' => 'decimal:4',
            'pcs' => 'decimal:4',
            'extent_acres' => 'integer',
            'extent_roods' => 'integer',
            'extent_perches' => 'decimal:2',
            'total_perches' => 'decimal:4',
            'total_acres' => 'decimal:4',
            'total_reservations_perches' => 'decimal:4',
            'saleable_perches' => 'decimal:4',
            'commercial_perches' => 'decimal:4',
            'commercial_extent_perches' => 'decimal:4',
            'residential_perches' => 'decimal:4',
            'residential_extent_perches' => 'decimal:4',
            'expected_outright_pct' => 'decimal:2',
            'expected_bank_loan_pct' => 'decimal:2',
            'expected_ep_pct' => 'decimal:2',
            'ep_dp_distribution_json' => 'array',
            'ep_tenure_distribution_json' => 'array',
            'monthly_sales_plan_json' => 'array',
            'land_bank_interest' => 'decimal:2',
            'bridging_interest' => 'decimal:2',
            'negotiated_price_per_perch' => 'decimal:2',
            'total_purchase_price' => 'decimal:2',
            'perch_cost_price' => 'decimal:2',
            'total_land_price' => 'decimal:2',
            'total_estimated_cost' => 'decimal:2',
            'cost_per_perch' => 'decimal:2',
            'total_projected_sales' => 'decimal:2',
            'avg_selling_price_per_perch' => 'decimal:2',
            'projected_profit' => 'decimal:2',
            'avg_profit_per_perch' => 'decimal:2',
            'roi_on_cost' => 'decimal:4',
            'roi_on_sales' => 'decimal:4',
            'monthly_roi_on_cost' => 'decimal:4',
            'monthly_roi_on_sales' => 'decimal:4',
            'introducer_commission' => 'decimal:2',
            'publish_to_website' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project): void {
            if ($project->isDirty(['extent_acres', 'extent_roods', 'extent_perches'])) {
                $project->acs = (float) ($project->extent_acres ?? 0);
                $project->rds = (float) ($project->extent_roods ?? 0);
                $project->pcs = (float) ($project->extent_perches ?? 0);
            } elseif ($project->isDirty(['acs', 'rds', 'pcs'])) {
                $project->extent_acres = (int) ($project->acs ?? 0);
                $project->extent_roods = (int) ($project->rds ?? 0);
                $project->extent_perches = round((float) ($project->pcs ?? 0), 2);
            }

            $totalPerches = LandExtentConverter::toPerches($project->acs, $project->rds, $project->pcs);
            if ($totalPerches > 0 || $project->isDirty(['acs', 'rds', 'pcs', 'extent_acres', 'extent_roods', 'extent_perches'])) {
                $project->total_perches = $totalPerches;
                $project->total_acres = LandExtentConverter::toAcres($totalPerches);
            }

            if ($project->isDirty('total_land_price')) {
                $project->total_purchase_price = (float) ($project->total_land_price ?? 0);
            } elseif ($project->isDirty('total_purchase_price')) {
                $project->total_land_price = (float) ($project->total_purchase_price ?? 0);
            }

            if ($project->isDirty('perch_cost_price')) {
                $project->negotiated_price_per_perch = (float) ($project->perch_cost_price ?? 0);
            } elseif ($project->isDirty('negotiated_price_per_perch')) {
                $project->perch_cost_price = (float) ($project->negotiated_price_per_perch ?? 0);
            }

            if ($project->isDirty('commercial_extent_perches')) {
                $project->commercial_perches = (float) ($project->commercial_extent_perches ?? 0);
            } elseif ($project->isDirty('commercial_perches')) {
                $project->commercial_extent_perches = (float) ($project->commercial_perches ?? 0);
            }

            if ($project->isDirty('residential_extent_perches')) {
                $project->residential_perches = (float) ($project->residential_extent_perches ?? 0);
            } elseif ($project->isDirty('residential_perches')) {
                $project->residential_extent_perches = (float) ($project->residential_perches ?? 0);
            }

            if ($project->isDirty('development_months')) {
                $project->development_period_months = (int) ($project->development_months ?: 3);
            } elseif ($project->isDirty('development_period_months')) {
                $project->development_months = (int) ($project->development_period_months ?: 3);
            }

            if ($project->isDirty('selling_months')) {
                $project->selling_period_months = (int) ($project->selling_months ?: 6);
            } elseif ($project->isDirty('selling_period_months')) {
                $project->selling_months = (int) ($project->selling_period_months ?: 6);
            }

            if ($project->isDirty('selling_start_date')) {
                $project->selling_starts_on = $project->selling_start_date;
            } elseif ($project->isDirty('selling_starts_on')) {
                $project->selling_start_date = $project->selling_starts_on;
            }

            $landPrice = (float) ($project->total_land_price ?: $project->total_purchase_price);
            if ($totalPerches > 0 && $landPrice > 0 && (float) $project->perch_cost_price === 0.0) {
                $computedCostPerPerch = round($landPrice / $totalPerches, 2);
                $project->perch_cost_price = $computedCostPerPerch;
                $project->negotiated_price_per_perch = $computedCostPerPerch;
            }

            if (empty($project->lifecycle_stage)) {
                $project->lifecycle_stage = self::stageFromLegacyStatus($project->status);
            } elseif ($project->isDirty('status') && ! $project->isDirty('lifecycle_stage')) {
                $project->lifecycle_stage = self::stageFromLegacyStatus($project->status);
            } elseif ($project->isDirty('lifecycle_stage') && ! $project->isDirty('status')) {
                $project->status = self::legacyStatusForStage((string) $project->lifecycle_stage);
            }

            foreach ([
                'total_perches',
                'total_acres',
                'total_reservations_perches',
                'saleable_perches',
                'commercial_perches',
                'residential_perches',
                'negotiated_price_per_perch',
                'total_purchase_price',
                'perch_cost_price',
                'total_land_price',
                'total_estimated_cost',
                'cost_per_perch',
                'total_projected_sales',
                'avg_selling_price_per_perch',
                'projected_profit',
                'avg_profit_per_perch',
                'roi_on_cost',
                'roi_on_sales',
                'monthly_roi_on_cost',
                'monthly_roi_on_sales',
                'introducer_commission',
            ] as $decimalField) {
                if ($project->{$decimalField} === null) {
                    $project->{$decimalField} = 0;
                }
            }
        });
    }

    public function introducer(): BelongsTo
    {
        return $this->belongsTo(LandIntroducer::class, 'introducer_id');
    }

    public function projectLandOwners(): HasMany
    {
        return $this->hasMany(ProjectLandOwner::class);
    }

    public function landOwners(): BelongsToMany
    {
        return $this->belongsToMany(LandOwner::class, 'project_land_owners')
            ->withPivot('ownership_share_pct')
            ->withTimestamps();
    }

    public function blockOutPlans(): HasMany
    {
        return $this->hasMany(BlockOutPlan::class);
    }

    /**
     * Land reserve allocations (Road, Drain, Open Space, etc.) used in feasibility extent deduction.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(ProjectReservation::class)->whereNull('reservation_code');
    }

    /**
     * Customer sales reservations & settlement contracts.
     */
    public function salesReservations(): HasMany
    {
        return $this->hasMany(ProjectReservation::class)->whereNotNull('reservation_code');
    }

    public function deedTransfers(): HasMany
    {
        return $this->hasMany(DeedTransfer::class);
    }

    public function valuableItems(): HasMany
    {
        return $this->hasMany(ProjectValuableItem::class);
    }

    public function costItems(): HasMany
    {
        return $this->hasMany(ProjectCostItem::class)->orderBy('sort_order');
    }

    public function developmentPlans(): HasMany
    {
        return $this->hasMany(ProjectDevelopmentPlan::class);
    }

    public function lots(): HasMany
    {
        return $this->hasMany(ProjectLot::class);
    }

    public function feasibility(): HasOne
    {
        return $this->hasOne(FinancialFeasibility::class);
    }

    public function easyPaymentSchedules(): HasMany
    {
        return $this->hasMany(EasyPaymentSchedule::class);
    }

    public function expenseVouchers(): HasMany
    {
        return $this->hasMany(ExpenseVoucher::class);
    }

    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class);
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

    public function regulatoryApprovals(): MorphMany
    {
        return $this->morphMany(RegulatoryApproval::class, 'approvable');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function localAuthority(): BelongsTo
    {
        return $this->belongsTo(LocalAuthority::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function assistantManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assistant_manager_user_id');
    }

    public function accountsManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accounts_manager_user_id');
    }

    public function branchManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'branch_manager_user_id');
    }

    public function director(): BelongsTo
    {
        return $this->belongsTo(User::class, 'director_approved_by');
    }

    public function ownerPayments(): HasMany
    {
        return $this->hasMany(ProjectOwnerPayment::class)->orderBy('tranche_number')->orderBy('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('deeds');
        $this->addMediaCollection('survey_plans');
        $this->addMediaCollection('lot_maps');
        $this->addMediaCollection('photos');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
