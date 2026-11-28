<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialFeasibility extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'outright_sales_pct' => 'decimal:2',
            'bank_loan_pct' => 'decimal:2',
            'ep_pct' => 'decimal:2',
            'ep_dp_distribution_json' => 'array',
            'ep_tenure_distribution_json' => 'array',
            'monthly_sales_plan_json' => 'array',
            'total_sales_value' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'profit_before_finance' => 'decimal:2',
            'finance_cost_land_bank' => 'decimal:2',
            'finance_cost_branch' => 'decimal:2',
            'land_bank_interest' => 'decimal:2',
            'bridging_interest' => 'decimal:2',
            'profit_after_finance' => 'decimal:2',
            'roi_on_cost' => 'decimal:4',
            'roi_on_sales' => 'decimal:4',
            'monthly_roi_on_cost' => 'decimal:4',
            'monthly_roi_on_sales' => 'decimal:4',
            'ep_sales_amount' => 'decimal:2',
            'ep_down_payment_amount' => 'decimal:2',
            'ep_investment_principal' => 'decimal:2',
            'total_ep_interest' => 'decimal:2',
            'total_ep_rentals' => 'decimal:2',
            'year_1_ep_principal' => 'decimal:2',
            'year_1_ep_interest' => 'decimal:2',
            'year_2_ep_principal' => 'decimal:2',
            'year_2_ep_interest' => 'decimal:2',
            'year_3_ep_principal' => 'decimal:2',
            'year_3_ep_interest' => 'decimal:2',
            'year_4_ep_principal' => 'decimal:2',
            'year_4_ep_interest' => 'decimal:2',
            'year_5_ep_principal' => 'decimal:2',
            'year_5_ep_interest' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
