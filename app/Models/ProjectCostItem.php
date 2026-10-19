<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCostItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:4',
            'budgeted_amount' => 'decimal:2',
            'actual_amount' => 'decimal:2',
            'cumulative_cache' => 'decimal:2',
            'cost_per_perch_cache' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCostCategory::class, 'category_id');
    }

    public function developmentPlans(): HasMany
    {
        return $this->hasMany(ProjectDevelopmentPlan::class, 'cost_item_id');
    }
}
