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
            'rate_pct' => 'decimal:2',
            'budgeted_amount' => 'decimal:2',
            'amount' => 'decimal:2',
            'actual_amount' => 'decimal:2',
            'cumulative_cache' => 'decimal:2',
            'cost_per_perch_cache' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ProjectCostItem $item): void {
            if ($item->isDirty('amount') && ! $item->isDirty('budgeted_amount')) {
                $item->budgeted_amount = (float) ($item->amount ?? 0);
            } elseif ($item->isDirty('budgeted_amount') || $item->amount === null) {
                $item->amount = (float) ($item->budgeted_amount ?? 0);
            }

            if ($item->isDirty('rate_pct') && ! $item->isDirty('rate')) {
                $item->rate = $item->rate_pct;
            } elseif ($item->isDirty('rate') && $item->rate_pct === null) {
                $item->rate_pct = $item->rate;
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCostCategory::class, 'category_id');
    }

    public function templateItem(): BelongsTo
    {
        return $this->belongsTo(ProjectCostTemplateItem::class, 'cost_template_item_id');
    }

    public function developmentPlans(): HasMany
    {
        return $this->hasMany(ProjectDevelopmentPlan::class, 'cost_item_id');
    }

    public function expenseVouchers(): HasMany
    {
        return $this->hasMany(ExpenseVoucher::class, 'cost_item_id');
    }
}
