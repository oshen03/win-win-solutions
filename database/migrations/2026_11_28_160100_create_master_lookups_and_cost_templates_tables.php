<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('province');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('local_authorities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained('districts')->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['Municipal Council', 'Urban Council', 'Pradeshiya Sabha'])->default('Pradeshiya Sabha');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('deed_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('requires_government_consent')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('project_cost_categories', function (Blueprint $table) {
            $table->string('code')->nullable()->unique()->after('id');
            $table->string('type')->default('development')->change();
            $table->string('cost_group')->default('development')->after('type'); // purchase, legal_survey, development, selling, financing
            $table->boolean('is_active')->default(true)->after('description');
        });

        Schema::create('project_cost_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cost_category_id')->constrained('project_cost_categories')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('default_rate_pct', 8, 4)->nullable();
            $table->enum('calculation_basis', ['fixed', 'pct_of_purchase_price', 'stamp_duty_slab', 'per_perch'])->default('fixed');
            $table->decimal('default_amount', 14, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_cost_template_items');

        Schema::table('project_cost_categories', function (Blueprint $table) {
            $table->dropColumn(['code', 'cost_group', 'is_active']);
        });

        Schema::dropIfExists('deed_types');
        Schema::dropIfExists('local_authorities');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('branches');
    }
};
