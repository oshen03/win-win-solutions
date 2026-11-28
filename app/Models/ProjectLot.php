<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectLot extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'plan_sequence' => 'integer',
            'extent_pcs' => 'decimal:4',
            'lot_extent' => 'decimal:4',
            'price_per_perch' => 'decimal:2',
            'perch_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'reservation_date' => 'date',
            'sold_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ProjectLot $lot): void {
            if ($lot->isDirty('lot_extent')) {
                $lot->extent_pcs = (float) ($lot->lot_extent ?? 0);
            } elseif ($lot->isDirty('extent_pcs')) {
                $lot->lot_extent = (float) ($lot->extent_pcs ?? 0);
            } elseif ((float) $lot->lot_extent === 0.0 && (float) $lot->extent_pcs > 0) {
                $lot->lot_extent = (float) $lot->extent_pcs;
            }

            if ($lot->isDirty('perch_price')) {
                $lot->price_per_perch = (float) ($lot->perch_price ?? 0);
            } elseif ($lot->isDirty('price_per_perch')) {
                $lot->perch_price = (float) ($lot->price_per_perch ?? 0);
            } elseif ((float) $lot->perch_price === 0.0 && (float) $lot->price_per_perch > 0) {
                $lot->perch_price = (float) $lot->price_per_perch;
            }

            if ($lot->isDirty('sale_price')) {
                $lot->total_price = (float) ($lot->sale_price ?? 0);
            } elseif ($lot->isDirty('total_price')) {
                $lot->sale_price = (float) ($lot->total_price ?? 0);
            } else {
                $extent = (float) ($lot->lot_extent ?: $lot->extent_pcs);
                $rate = (float) ($lot->perch_price ?: $lot->price_per_perch);
                if ($extent > 0 && $rate > 0 && (float) $lot->sale_price === 0.0) {
                    $computed = round($extent * $rate, 2);
                    $lot->sale_price = $computed;
                    $lot->total_price = $computed;
                }
            }

            if (empty($lot->project_id) && ! empty($lot->block_out_plan_id)) {
                $lot->project_id = BlockOutPlan::where('id', $lot->block_out_plan_id)->value('project_id');
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function blockOutPlan(): BelongsTo
    {
        return $this->belongsTo(BlockOutPlan::class, 'block_out_plan_id');
    }

    public function salesReservations(): HasMany
    {
        return $this->hasMany(ProjectReservation::class, 'lot_id');
    }

    public function deedTransfer(): HasOne
    {
        return $this->hasOne(DeedTransfer::class, 'lot_id');
    }

    public function easyPaymentSchedule(): HasOne
    {
        return $this->hasOne(EasyPaymentSchedule::class, 'lot_id');
    }
}
