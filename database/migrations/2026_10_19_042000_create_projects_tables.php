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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('location')->nullable();
            $table->string('branch')->default('Kandy');
            $table->date('date_of_purchase')->nullable();
            $table->date('selling_starts_on')->nullable();
            
            // Timeline (Months)
            $table->unsignedInteger('project_period_months')->default(9);
            $table->unsignedInteger('development_period_months')->default(3);
            $table->unsignedInteger('selling_period_months')->default(6);

            // Landowner details
            $table->string('landowner_name')->nullable();
            $table->text('landowner_address')->nullable();
            $table->string('landowner_phone')->nullable();
            $table->string('landowner_nic')->nullable();

            // Introducer details
            $table->string('introducer_name')->nullable();
            $table->text('introducer_address')->nullable();
            $table->string('introducer_phone')->nullable();
            $table->decimal('introducer_commission', 15, 2)->default(0);

            // Land Extent (Acs, Rds, Pcs)
            $table->decimal('acs', 10, 4)->default(0);
            $table->decimal('rds', 10, 4)->default(0);
            $table->decimal('pcs', 10, 4)->default(0);
            $table->decimal('total_perches', 12, 4)->default(0);
            $table->decimal('total_reservations_perches', 12, 4)->default(0);
            $table->decimal('saleable_perches', 12, 4)->default(0);

            // Classification Extent
            $table->decimal('commercial_perches', 12, 4)->default(0);
            $table->decimal('residential_perches', 12, 4)->default(0);

            // Pricing & Valuation
            $table->decimal('negotiated_price_per_perch', 15, 2)->default(0);
            $table->decimal('total_purchase_price', 15, 2)->default(0);

            // Cached Cost & Financials
            $table->decimal('total_estimated_cost', 15, 2)->default(0);
            $table->decimal('cost_per_perch', 15, 2)->default(0);
            $table->decimal('total_projected_sales', 15, 2)->default(0);
            $table->decimal('avg_selling_price_per_perch', 15, 2)->default(0);
            $table->decimal('projected_profit', 15, 2)->default(0);
            $table->decimal('avg_profit_per_perch', 15, 2)->default(0);

            // ROI Metrics
            $table->decimal('roi_on_cost', 8, 4)->default(0);
            $table->decimal('roi_on_sales', 8, 4)->default(0);
            $table->decimal('monthly_roi_on_cost', 8, 4)->default(0);
            $table->decimal('monthly_roi_on_sales', 8, 4)->default(0);

            // Status & Approval Workflow
            $table->enum('status', ['Draft', 'Pending Approval', 'Approved', 'In Development', 'Selling', 'Completed', 'Archived'])->default('Draft');
            $table->enum('approval_stage', ['Draft', 'Assistant Manager', 'Manager Accounts', 'Branch Manager', 'Director Approved'])->default('Draft');
            
            $table->timestamp('assistant_manager_approved_at')->nullable();
            $table->foreignId('assistant_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamp('accounts_manager_approved_at')->nullable();
            $table->foreignId('accounts_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamp('branch_manager_approved_at')->nullable();
            $table->foreignId('branch_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamp('director_approved_at')->nullable();
            $table->foreignId('director_approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('project_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('reservation_type'); // Road, Drain, Open Space, Public Purpose, Canal, High Tension Line, Other
            $table->decimal('extent_pcs', 10, 4)->default(0);
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('project_valuable_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('item_name'); // Sheds, Coconut Trees, Jack Trees, Teak, Structures, etc.
            $table->unsignedInteger('quantity')->default(0);
            $table->decimal('estimated_value', 15, 2)->default(0);
            $table->decimal('salvage_valuation', 15, 2)->default(0);
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_valuable_items');
        Schema::dropIfExists('project_reservations');
        Schema::dropIfExists('projects');
    }
};
