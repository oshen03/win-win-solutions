<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlockOutPlan extends Model
{
    use HasFactory;

    protected $table = 'project_block_out_plans';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_blocks' => 'integer',
            'salable_area_perch' => 'decimal:4',
            'common_area_perch' => 'decimal:4',
            'drawn_date' => 'date',
            'finance_cost' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lots(): HasMany
    {
        return $this->hasMany(ProjectLot::class, 'block_out_plan_id')->orderBy('plan_sequence');
    }
}
