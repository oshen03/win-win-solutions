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
        Schema::create('project_cost_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // purchase, survey, site_prep, civil, utility, admin_marketing, authority
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('project_cost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('project_cost_categories')->cascadeOnDelete();
            $table->string('item_name');
            $table->decimal('rate', 8, 4)->nullable(); // e.g., 0.04 for stamp duty, 0.01 for legal
            $table->decimal('budgeted_amount', 15, 2)->default(0);
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->decimal('cumulative_cache', 15, 2)->default(0);
            $table->decimal('cost_per_perch_cache', 15, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('project_development_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('project_cost_categories')->nullOnDelete();
            $table->foreignId('cost_item_id')->nullable()->constrained('project_cost_items')->cascadeOnDelete();
            $table->string('item_title')->nullable();
            $table->unsignedTinyInteger('month_number'); // 1 to 12
            $table->decimal('percentage', 5, 2)->default(0); // 0 to 100%
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_development_plans');
        Schema::dropIfExists('project_cost_items');
        Schema::dropIfExists('project_cost_categories');
    }
};
