<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulatory_approvals', function (Blueprint $table) {
            $table->id();
            $table->morphs('approvable');
            $table->enum('approval_type', [
                'Survey_Plan_Approval',
                'UDA_Development_Permit',
                'Pradeshiya_Sabha_Approval',
                'Street_Line_Certificate',
                'Non_Vesting_Certificate',
                'CEB_Electricity_Extension',
                'NWSDB_Water_Main',
                'CEA_Environmental_Clearance',
                'Demolition_Permit',
                'Other',
            ])->default('Other');

            $table->string('authority_name')->nullable();
            $table->foreignId('local_authority_id')->nullable()->constrained('local_authorities')->nullOnDelete();
            $table->string('application_ref_no')->nullable();
            $table->date('submitted_date')->nullable();
            $table->date('expected_clearance_date')->nullable();
            $table->date('cleared_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('fee_paid', 12, 2)->default(0);
            $table->enum('status', ['Not_Started', 'Submitted', 'Query_Raised', 'Approved', 'Rejected'])
                ->default('Not_Started')
                ->index();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('document_path')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // Support 'Feasibility_Pending' & field land intake metadata on projects
        Schema::table('projects', function (Blueprint $table) {
            $table->string('status', 50)->default('Draft')->change();
            $table->decimal('road_width_ft', 6, 2)->nullable()->after('location');
            $table->text('flood_slope_risk_notes')->nullable()->after('environment_data');
            $table->string('utility_proximity_notes')->nullable()->after('flood_slope_risk_notes');
            $table->foreignId('district_id')->nullable()->after('branch')->constrained('districts')->nullOnDelete();
            $table->foreignId('local_authority_id')->nullable()->after('district_id')->constrained('local_authorities')->nullOnDelete();
        });

        // Support 'Pending_Review', field officer attribution, and signed mandate on brokerage_properties
        Schema::table('brokerage_properties', function (Blueprint $table) {
            $table->string('status', 50)->default('Draft')->change();
            $table->foreignId('field_officer_id')->nullable()->after('assigned_agent_id')->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->after('field_officer_id')->constrained('users')->nullOnDelete();
            $table->string('signed_mandate_path')->nullable()->after('agreed_commission_fixed');
        });

        // Enhance brokerage_inspections for GPS, interest temperature, lot inspections & photo check-ins
        Schema::table('brokerage_inspections', function (Blueprint $table) {
            $table->foreignId('property_id')->nullable()->change();
            $table->foreignId('lot_id')->nullable()->after('property_id')->constrained('project_lots')->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable()->after('inspection_date');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->enum('interest_temperature', ['Hot', 'Warm', 'Cold'])->nullable()->after('longitude');
            $table->decimal('offered_price', 14, 2)->nullable()->after('interest_temperature');
            $table->text('objections')->nullable()->after('customer_feedback');
            $table->date('next_follow_up_date')->nullable()->after('objections');
            $table->string('photo_path')->nullable()->after('next_follow_up_date');
        });
    }

    public function down(): void
    {
        Schema::table('brokerage_inspections', function (Blueprint $table) {
            $table->dropForeign(['lot_id']);
            $table->dropColumn([
                'lot_id',
                'latitude',
                'longitude',
                'interest_temperature',
                'offered_price',
                'objections',
                'next_follow_up_date',
                'photo_path',
            ]);
        });

        Schema::table('brokerage_properties', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['field_officer_id']);
            $table->dropColumn(['created_by', 'field_officer_id', 'signed_mandate_path']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['local_authority_id']);
            $table->dropForeign(['district_id']);
            $table->dropColumn([
                'road_width_ft',
                'flood_slope_risk_notes',
                'utility_proximity_notes',
                'district_id',
                'local_authority_id',
            ]);
        });

        Schema::dropIfExists('regulatory_approvals');
    }
};
