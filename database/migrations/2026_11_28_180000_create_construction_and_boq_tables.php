<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boq_rate_items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('category', [
                'Surveying_Demolition',
                'Civil_Construction',
                'Road_Drainage',
                'Solar_Engineering',
                'Utility_Approvals',
                'Digital_Services',
            ])->index();
            $table->string('name');
            $table->enum('unit', ['Sq.ft', 'Cube', 'Perch', 'Linear_Ft', 'Lump_Sum', 'kW', 'Nos', 'Days'])->default('Nos');
            $table->decimal('material_rate', 14, 2)->default(0);
            $table->decimal('labour_rate', 14, 2)->default(0);
            $table->decimal('default_unit_rate', 14, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('prepared_by_id')->constrained('users')->cascadeOnDelete();

            $table->enum('vertical', [
                'Residential_Construction',
                'Land_Development_Contract',
                'Solar_Engineering',
                'Digital_Services',
            ])->default('Residential_Construction');
            $table->string('title');
            $table->string('site_location')->nullable();
            $table->foreignId('site_district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->date('quotation_date');
            $table->date('valid_until_date')->nullable();

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('margin_pct', 5, 2)->default(15.00);
            $table->decimal('margin_amount', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);

            $table->boolean('apply_sscl')->default(true);
            $table->decimal('sscl_pct', 5, 2)->default(2.50);
            $table->decimal('sscl_amount', 14, 2)->default(0);

            $table->boolean('apply_vat')->default(true);
            $table->decimal('vat_pct', 5, 2)->default(18.00);
            $table->decimal('vat_amount', 14, 2)->default(0);

            $table->decimal('grand_total', 14, 2)->default(0);

            $table->enum('status', ['Draft', 'Sent', 'Approved', 'Rejected', 'Converted'])->default('Draft')->index();
            $table->longText('terms_and_conditions')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
            $table->foreignId('boq_rate_item_id')->nullable()->constrained('boq_rate_items')->nullOnDelete();
            $table->string('section_name')->default('General Works');
            $table->string('description');
            $table->string('unit')->default('Nos');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('unit_rate', 14, 2)->default(0);
            $table->decimal('line_total', 14, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_no')->unique();
            $table->foreignId('quotation_id')->nullable()->constrained('quotations')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('site_engineer_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('vertical')->default('Residential_Construction');
            $table->string('title');
            $table->string('site_location')->nullable();

            $table->decimal('contract_value', 14, 2)->default(0);
            $table->decimal('approved_variations_total', 14, 2)->default(0);
            $table->decimal('retention_pct', 5, 2)->default(5.00);
            $table->decimal('mobilization_advance_pct', 5, 2)->default(20.00);
            $table->decimal('total_invoiced', 14, 2)->default(0);
            $table->decimal('total_collected', 14, 2)->default(0);

            $table->date('start_date')->nullable();
            $table->date('expected_completion_date')->nullable();
            $table->date('actual_completion_date')->nullable();
            $table->decimal('progress_pct', 5, 2)->default(0);
            $table->enum('status', [
                'Mobilizing',
                'In_Progress',
                'On_Hold',
                'Handed_Over',
                'Defects_Liability',
                'Completed',
                'Terminated',
            ])->default('Mobilizing')->index();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('contract_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_contract_id')->constrained('service_contracts')->cascadeOnDelete();
            $table->string('stage_name');
            $table->decimal('weight_pct', 5, 2)->default(0);
            $table->decimal('gross_amount', 14, 2)->default(0);
            $table->decimal('retention_deducted', 14, 2)->default(0);
            $table->decimal('net_payable', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->string('invoice_no')->nullable()->unique();
            $table->timestamp('invoiced_at')->nullable();
            $table->enum('status', ['Pending', 'Invoiced', 'Partially_Paid', 'Paid'])->default('Pending')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contract_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_contract_id')->constrained('service_contracts')->cascadeOnDelete();
            $table->string('variation_no');
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('amount', 14, 2);
            $table->enum('status', ['Pending_Approval', 'Approved', 'Rejected'])->default('Pending_Approval')->index();
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('daily_site_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_contract_id')->nullable()->constrained('service_contracts')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('logged_by_id')->constrained('users')->cascadeOnDelete();
            $table->date('log_date')->index();
            $table->enum('weather', ['Clear', 'Rainy', 'Heavy_Rain', 'Overcast'])->default('Clear');
            $table->unsignedInteger('skilled_labour_count')->default(0);
            $table->unsignedInteger('unskilled_labour_count')->default(0);
            $table->text('machinery_used')->nullable();
            $table->text('work_completed');
            $table->text('issues_or_delays')->nullable();
            $table->decimal('reported_progress_pct', 5, 2)->nullable();
            $table->json('photo_paths')->nullable();
            $table->timestamps();
        });

        Schema::create('material_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('requisition_no')->unique();
            $table->foreignId('service_contract_id')->nullable()->constrained('service_contracts')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            $table->date('required_date')->nullable();
            $table->string('supplier_name')->nullable();
            $table->json('items_json')->nullable();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->enum('status', ['Requested', 'Approved', 'Ordered', 'Delivered_GRN', 'Rejected'])->default('Requested')->index();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('grn_received_at')->nullable();
            $table->string('grn_delivery_note_path')->nullable();
            $table->foreignId('expense_voucher_id')->nullable()->constrained('expense_vouchers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('subcontractor_claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_no')->unique();
            $table->foreignId('service_contract_id')->nullable()->constrained('service_contracts')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('subcontractor_name');
            $table->string('subcontractor_phone')->nullable();
            $table->text('work_description');
            $table->date('claim_date');
            $table->decimal('claimed_amount', 14, 2);
            $table->decimal('certified_amount', 14, 2)->nullable();
            $table->enum('status', ['Submitted', 'Certified', 'Paid', 'Rejected'])->default('Submitted')->index();
            $table->foreignId('certified_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('expense_voucher_id')->nullable()->constrained('expense_vouchers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('solar_installations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_contract_id')->constrained('service_contracts')->cascadeOnDelete();
            $table->decimal('capacity_kw', 8, 2);
            $table->enum('scheme', ['Net_Metering', 'Net_Accounting', 'Net_Plus', 'Off_Grid'])->default('Net_Metering');
            $table->enum('utility_provider', ['CEB', 'LECO'])->default('CEB');
            $table->string('electricity_account_no')->nullable();
            $table->string('inverter_brand_model')->nullable();
            $table->string('inverter_serial_no')->nullable();
            $table->string('panel_brand_count')->nullable();
            $table->json('panel_serial_numbers_json')->nullable();
            $table->date('warranty_expiry_date')->nullable();
            $table->date('clearance_applied_date')->nullable();
            $table->date('clearance_approved_date')->nullable();
            $table->date('installation_date')->nullable();
            $table->date('grid_sync_date')->nullable();
            $table->enum('status', [
                'Clearance_Pending',
                'Clearance_Approved',
                'Installing',
                'Inspection_Pending',
                'Grid_Synchronized',
            ])->default('Clearance_Pending')->index();
            $table->timestamps();
        });

        // Connect Construction Contracts & Milestones into PaymentReceipts & ExpenseVouchers
        Schema::table('payment_receipts', function (Blueprint $table) {
            $table->string('receipt_type', 60)->default('Reservation_Deposit')->change();
            $table->foreignId('service_contract_id')->nullable()->after('brokerage_commission_id')->constrained('service_contracts')->nullOnDelete();
            $table->foreignId('contract_milestone_id')->nullable()->after('service_contract_id')->constrained('contract_milestones')->nullOnDelete();
        });

        Schema::table('expense_vouchers', function (Blueprint $table) {
            $table->foreignId('service_contract_id')->nullable()->after('project_id')->constrained('service_contracts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('expense_vouchers', function (Blueprint $table) {
            $table->dropForeign(['service_contract_id']);
            $table->dropColumn('service_contract_id');
        });

        Schema::table('payment_receipts', function (Blueprint $table) {
            $table->dropForeign(['contract_milestone_id']);
            $table->dropForeign(['service_contract_id']);
            $table->dropColumn(['contract_milestone_id', 'service_contract_id']);
        });

        Schema::dropIfExists('solar_installations');
        Schema::dropIfExists('subcontractor_claims');
        Schema::dropIfExists('material_requisitions');
        Schema::dropIfExists('daily_site_logs');
        Schema::dropIfExists('contract_variations');
        Schema::dropIfExists('contract_milestones');
        Schema::dropIfExists('service_contracts');
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('boq_rate_items');
    }
};
