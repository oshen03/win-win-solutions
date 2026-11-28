<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCostCategory extends Model
{
    use HasFactory;

    public const COST_GROUPS = [
        'purchase' => 'Purchase Consideration',
        'legal_survey' => 'Legal, Survey & Statutory',
        'development' => 'Site & Civil Development',
        'selling' => 'Sales & Marketing',
        'financing' => 'Financing & Interest',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProjectCostItem::class, 'category_id')->orderBy('sort_order');
    }

    public function templateItems(): HasMany
    {
        return $this->hasMany(ProjectCostTemplateItem::class, 'cost_category_id')->orderBy('sort_order');
    }
}
