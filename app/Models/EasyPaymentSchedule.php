<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EasyPaymentSchedule extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'down_payment_pct' => 'decimal:2',
            'interest_rate_pct' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'down_payment_amount' => 'decimal:2',
            'principal_amount' => 'decimal:2',
            'total_interest' => 'decimal:2',
            'monthly_rental' => 'decimal:2',
            'year_1_principal' => 'decimal:2',
            'year_1_interest' => 'decimal:2',
            'year_2_principal' => 'decimal:2',
            'year_2_interest' => 'decimal:2',
            'year_3_principal' => 'decimal:2',
            'year_3_interest' => 'decimal:2',
            'year_4_principal' => 'decimal:2',
            'year_4_interest' => 'decimal:2',
            'year_5_principal' => 'decimal:2',
            'year_5_interest' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(ProjectLot::class, 'lot_id');
    }
}
