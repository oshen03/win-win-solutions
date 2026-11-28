<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectCostTemplateItem extends Model
{
    use HasFactory;

    public const CALCULATION_BASES = [
        'fixed' => 'Fixed Amount (LKR)',
        'pct_of_purchase_price' => '% of Purchase Price',
        'stamp_duty_slab' => 'Sri Lanka Stamp Duty Slab (3% + 4%)',
        'per_perch' => 'Rate Per Perch',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'default_rate_pct' => 'decimal:4',
            'default_amount' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCostCategory::class, 'cost_category_id');
    }
}
