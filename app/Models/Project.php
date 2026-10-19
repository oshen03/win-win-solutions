<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date_of_purchase' => 'date',
            'selling_starts_on' => 'date',
            'assistant_manager_approved_at' => 'datetime',
            'accounts_manager_approved_at' => 'datetime',
            'branch_manager_approved_at' => 'datetime',
            'director_approved_at' => 'datetime',
            'acs' => 'decimal:4',
            'rds' => 'decimal:4',
            'pcs' => 'decimal:4',
            'total_perches' => 'decimal:4',
            'total_reservations_perches' => 'decimal:4',
            'saleable_perches' => 'decimal:4',
            'commercial_perches' => 'decimal:4',
            'residential_perches' => 'decimal:4',
            'negotiated_price_per_perch' => 'decimal:2',
            'total_purchase_price' => 'decimal:2',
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
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(ProjectReservation::class);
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

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('deeds');
        $this->addMediaCollection('survey_plans');
        $this->addMediaCollection('lot_maps');
        $this->addMediaCollection('photos');
    }
}
