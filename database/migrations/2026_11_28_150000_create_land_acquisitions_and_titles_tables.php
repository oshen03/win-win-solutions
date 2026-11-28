<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('land_introducers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('nic')->nullable();
            $table->decimal('commission_rate', 8, 2)->default(0);
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('land_owners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('nic')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        Schema::create('project_land_owners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('land_owner_id')->constrained('land_owners')->cascadeOnDelete();
            $table->decimal('ownership_share_pct', 5, 2)->default(100.00);
            $table->timestamps();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('introducer_id')->nullable()->after('created_by_user_id')->constrained('land_introducers')->nullOnDelete();
            $table->date('introduced_date')->nullable()->after('introducer_id');

            $table->string('property_name_as_per_deed')->nullable()->after('location');
            $table->string('district')->nullable()->after('property_name_as_per_deed');
            $table->string('local_authority')->nullable()->after('district');
            $table->text('street_address')->nullable()->after('local_authority');
            $table->text('land_remarks')->nullable()->after('street_address');
            $table->text('environment_data')->nullable()->after('land_remarks');

            $table->integer('extent_acres')->default(0)->after('pcs');
            $table->integer('extent_roods')->default(0)->after('extent_acres');
            $table->decimal('extent_perches', 8, 2)->default(0)->after('extent_roods');
            $table->decimal('total_acres', 10, 4)->default(0)->after('total_perches');

            $table->decimal('perch_cost_price', 15, 2)->default(0)->after('total_purchase_price');
            $table->decimal('total_land_price', 15, 2)->default(0)->after('perch_cost_price');

            $table->string('plan_number')->nullable()->after('notes');
            $table->string('deed_number')->nullable()->after('plan_number');
            $table->string('drawn_by')->nullable()->after('deed_number');
            $table->date('drawn_date')->nullable()->after('drawn_by');
            $table->string('attest_by')->nullable()->after('drawn_date');
            $table->date('attest_date')->nullable()->after('attest_by');
            $table->string('plan_copy_path')->nullable()->after('attest_date');
            $table->string('deed_copy_path')->nullable()->after('plan_copy_path');
        });

        // Synchronize existing projects rows with the new normalized columns
        DB::table('projects')->orderBy('id')->each(function ($project): void {
            DB::table('projects')
                ->where('id', $project->id)
                ->update([
                    'extent_acres' => (int) ($project->acs ?? 0),
                    'extent_roods' => (int) ($project->rds ?? 0),
                    'extent_perches' => round((float) ($project->pcs ?? 0), 2),
                    'total_acres' => round(((float) ($project->total_perches ?? 0)) / 160, 4),
                    'perch_cost_price' => (float) ($project->negotiated_price_per_perch ?? 0),
                    'total_land_price' => (float) ($project->total_purchase_price ?? 0),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['introducer_id']);
            $table->dropColumn([
                'introducer_id',
                'introduced_date',
                'property_name_as_per_deed',
                'district',
                'local_authority',
                'street_address',
                'land_remarks',
                'environment_data',
                'extent_acres',
                'extent_roods',
                'extent_perches',
                'total_acres',
                'perch_cost_price',
                'total_land_price',
                'plan_number',
                'deed_number',
                'drawn_by',
                'drawn_date',
                'attest_by',
                'attest_date',
                'plan_copy_path',
                'deed_copy_path',
            ]);
        });

        Schema::dropIfExists('project_land_owners');
        Schema::dropIfExists('land_owners');
        Schema::dropIfExists('land_introducers');
    }
};
