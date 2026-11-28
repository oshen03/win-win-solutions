<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->decimal('commercial_extent_perches', 12, 4)->default(0)->after('commercial_perches');
            $table->decimal('residential_extent_perches', 12, 4)->default(0)->after('residential_perches');
            $table->unsignedInteger('development_months')->default(3)->after('development_period_months');
            $table->unsignedInteger('selling_months')->default(6)->after('selling_period_months');
            $table->date('selling_start_date')->nullable()->after('selling_starts_on');

            $table->decimal('expected_outright_pct', 5, 2)->default(100.00)->after('monthly_roi_on_sales');
            $table->decimal('expected_bank_loan_pct', 5, 2)->default(0.00)->after('expected_outright_pct');
            $table->decimal('expected_ep_pct', 5, 2)->default(0.00)->after('expected_bank_loan_pct');

            $table->json('ep_dp_distribution_json')->nullable()->after('expected_ep_pct');
            $table->json('ep_tenure_distribution_json')->nullable()->after('ep_dp_distribution_json');
            $table->json('monthly_sales_plan_json')->nullable()->after('ep_tenure_distribution_json');

            $table->decimal('land_bank_interest', 14, 2)->default(0.00)->after('monthly_sales_plan_json');
            $table->decimal('bridging_interest', 14, 2)->default(0.00)->after('land_bank_interest');
        });

        Schema::table('financial_feasibilities', function (Blueprint $table) {
            $table->json('ep_dp_distribution_json')->nullable()->after('ep_pct');
            $table->json('ep_tenure_distribution_json')->nullable()->after('ep_dp_distribution_json');
            $table->json('monthly_sales_plan_json')->nullable()->after('ep_tenure_distribution_json');
            $table->decimal('land_bank_interest', 14, 2)->default(0.00)->after('finance_cost_branch');
            $table->decimal('bridging_interest', 14, 2)->default(0.00)->after('land_bank_interest');
        });

        Schema::table('project_cost_items', function (Blueprint $table) {
            $table->foreignId('cost_template_item_id')
                ->nullable()
                ->after('category_id')
                ->constrained('project_cost_template_items')
                ->nullOnDelete();
            $table->decimal('rate_pct', 6, 2)->nullable()->after('rate');
            $table->decimal('amount', 15, 2)->nullable()->after('budgeted_amount');
        });

        DB::table('project_cost_items')->update([
            'amount' => DB::raw('budgeted_amount'),
            'rate_pct' => DB::raw('rate'),
        ]);
    }

    public function down(): void
    {
        Schema::table('project_cost_items', function (Blueprint $table) {
            $table->dropForeign(['cost_template_item_id']);
            $table->dropColumn(['cost_template_item_id', 'rate_pct', 'amount']);
        });

        Schema::table('financial_feasibilities', function (Blueprint $table) {
            $table->dropColumn([
                'ep_dp_distribution_json',
                'ep_tenure_distribution_json',
                'monthly_sales_plan_json',
                'land_bank_interest',
                'bridging_interest',
            ]);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'commercial_extent_perches',
                'residential_extent_perches',
                'development_months',
                'selling_months',
                'selling_start_date',
                'expected_outright_pct',
                'expected_bank_loan_pct',
                'expected_ep_pct',
                'ep_dp_distribution_json',
                'ep_tenure_distribution_json',
                'monthly_sales_plan_json',
                'land_bank_interest',
                'bridging_interest',
            ]);
        });
    }
};
