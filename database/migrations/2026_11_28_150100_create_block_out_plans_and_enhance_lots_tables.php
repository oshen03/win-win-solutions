<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_block_out_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('plan_number');
            $table->unsignedInteger('total_blocks')->default(0);
            $table->decimal('salable_area_perch', 12, 4)->default(0);
            $table->decimal('common_area_perch', 12, 4)->default(0);
            $table->string('drawn_by')->nullable();
            $table->date('drawn_date')->nullable();
            $table->decimal('finance_cost', 15, 2)->default(0);
            $table->string('plan_file_path')->nullable();
            $table->string('status')->default('Draft'); // Draft, Approved, Active
            $table->timestamps();
        });

        Schema::table('project_lots', function (Blueprint $table) {
            $table->foreignId('block_out_plan_id')->nullable()->after('project_id')->constrained('project_block_out_plans')->nullOnDelete();
            $table->unsignedInteger('plan_sequence')->nullable()->after('lot_number');
            $table->decimal('lot_extent', 10, 4)->default(0)->after('extent_pcs');
            $table->decimal('perch_price', 15, 2)->default(0)->after('price_per_perch');
            $table->decimal('sale_price', 15, 2)->default(0)->after('total_price');
        });

        DB::table('project_lots')->orderBy('id')->each(function ($lot): void {
            DB::table('project_lots')
                ->where('id', $lot->id)
                ->update([
                    'lot_extent' => (float) ($lot->extent_pcs ?? 0),
                    'perch_price' => (float) ($lot->price_per_perch ?? 0),
                    'sale_price' => (float) ($lot->total_price ?? 0),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('project_lots', function (Blueprint $table) {
            $table->dropForeign(['block_out_plan_id']);
            $table->dropColumn([
                'block_out_plan_id',
                'plan_sequence',
                'lot_extent',
                'perch_price',
                'sale_price',
            ]);
        });

        Schema::dropIfExists('project_block_out_plans');
    }
};
