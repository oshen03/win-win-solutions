<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectLot extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'extent_pcs' => 'decimal:4',
            'price_per_perch' => 'decimal:2',
            'total_price' => 'decimal:2',
            'reservation_date' => 'date',
            'sold_date' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function easyPaymentSchedule(): HasOne
    {
        return $this->hasOne(EasyPaymentSchedule::class, 'lot_id');
    }
}
