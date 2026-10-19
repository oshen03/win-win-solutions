<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('lot_number'); // e.g. Lot 01, Block A
            $table->decimal('extent_pcs', 10, 4);
            $table->decimal('price_per_perch', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['Available', 'Reserved', 'Sold'])->default('Available');
            $table->enum('sales_method', ['Outright', 'Bank Loan', 'Easy Payment'])->nullable();
            
            // Buyer details
            $table->string('buyer_name')->nullable();
            $table->string('buyer_phone')->nullable();
            $table->string('buyer_nic')->nullable();
            $table->date('reservation_date')->nullable();
            $table->date('sold_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('financial_feasibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained('projects')->cascadeOnDelete();
            
            // Expected Sales Method Mix (%)
            $table->decimal('outright_sales_pct', 5, 2)->default(100.00);
            $table->decimal('bank_loan_pct', 5, 2)->default(0.00);
            $table->decimal('ep_pct', 5, 2)->default(0.00);

            // Sales & Cost Summary
            $table->decimal('total_sales_value', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->decimal('profit_before_finance', 15, 2)->default(0);

            // Financing Costs
            $table->decimal('finance_cost_land_bank', 15, 2)->default(0);
            $table->decimal('finance_cost_branch', 15, 2)->default(0);
            $table->decimal('profit_after_finance', 15, 2)->default(0);

            // Return on Investment
            $table->decimal('roi_on_cost', 8, 4)->default(0);
            $table->decimal('roi_on_sales', 8, 4)->default(0);
            $table->decimal('monthly_roi_on_cost', 8, 4)->default(0);
            $table->decimal('monthly_roi_on_sales', 8, 4)->default(0);

            // Easy Payment Aggregates
            $table->decimal('ep_sales_amount', 15, 2)->default(0);
            $table->decimal('ep_down_payment_amount', 15, 2)->default(0);
            $table->decimal('ep_investment_principal', 15, 2)->default(0);
            $table->decimal('total_ep_interest', 15, 2)->default(0);
            $table->decimal('total_ep_rentals', 15, 2)->default(0);

            // Annual EP breakdown caches
            $table->decimal('year_1_ep_principal', 15, 2)->default(0);
            $table->decimal('year_1_ep_interest', 15, 2)->default(0);
            $table->decimal('year_2_ep_principal', 15, 2)->default(0);
            $table->decimal('year_2_ep_interest', 15, 2)->default(0);
            $table->decimal('year_3_ep_principal', 15, 2)->default(0);
            $table->decimal('year_3_ep_interest', 15, 2)->default(0);
            $table->decimal('year_4_ep_principal', 15, 2)->default(0);
            $table->decimal('year_4_ep_interest', 15, 2)->default(0);
            $table->decimal('year_5_ep_principal', 15, 2)->default(0);
            $table->decimal('year_5_ep_interest', 15, 2)->default(0);

            $table->timestamps();
        });

        Schema::create('easy_payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('project_lots')->nullOnDelete();
            $table->string('plan_name')->default('Easy Payment Plan');
            $table->decimal('down_payment_pct', 5, 2)->default(30.00); // 30%, 40%, 50%
            $table->unsignedInteger('tenure_months')->default(60); // 12, 24, 36, 48, 60
            $table->decimal('interest_rate_pct', 5, 2)->default(18.00);
            
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('down_payment_amount', 15, 2)->default(0);
            $table->decimal('principal_amount', 15, 2)->default(0);
            $table->decimal('total_interest', 15, 2)->default(0);
            $table->decimal('monthly_rental', 15, 2)->default(0);

            // Distribution over Year 1 through 5
            $table->decimal('year_1_principal', 15, 2)->default(0);
            $table->decimal('year_1_interest', 15, 2)->default(0);
            $table->decimal('year_2_principal', 15, 2)->default(0);
            $table->decimal('year_2_interest', 15, 2)->default(0);
            $table->decimal('year_3_principal', 15, 2)->default(0);
            $table->decimal('year_3_interest', 15, 2)->default(0);
            $table->decimal('year_4_principal', 15, 2)->default(0);
            $table->decimal('year_4_interest', 15, 2)->default(0);
            $table->decimal('year_5_principal', 15, 2)->default(0);
            $table->decimal('year_5_interest', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('easy_payment_schedules');
        Schema::dropIfExists('financial_feasibilities');
        Schema::dropIfExists('project_lots');
    }
};
