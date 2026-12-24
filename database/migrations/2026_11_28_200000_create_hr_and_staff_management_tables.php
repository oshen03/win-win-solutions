<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('reporting_manager_id')->nullable()->constrained('staff_profiles')->nullOnDelete();

            // Personal & KYC
            $table->enum('title', ['Mr', 'Mrs', 'Ms', 'Dr'])->default('Mr');
            $table->string('full_name');
            $table->string('name_with_initials')->nullable();
            $table->string('nic_number')->unique();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Male');
            $table->string('marital_status')->nullable();
            $table->string('photo_path')->nullable();

            // Contact & Emergency
            $table->string('phone_primary');
            $table->string('phone_whatsapp')->nullable();
            $table->string('personal_email')->nullable();
            $table->text('permanent_address');
            $table->text('current_address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->string('emergency_contact_phone')->nullable();

            // Employment
            $table->enum('department', [
                'Executive_Directors',
                'Real_Estate_Sales',
                'Land_Development',
                'Construction_Engineering',
                'Accounts_Finance',
                'Legal',
                'Administration',
                'Digital_IT',
                'Site_Operations',
            ])->default('Real_Estate_Sales')->index();
            $table->string('designation');
            $table->enum('employment_type', ['Permanent', 'Probation', 'Contract', 'Commission_Only', 'Casual'])
                ->default('Permanent');
            $table->date('joined_date');
            $table->date('confirmation_date')->nullable();
            $table->date('resigned_date')->nullable();
            $table->enum('status', ['Active', 'On_Leave', 'Suspended', 'Resigned', 'Terminated'])
                ->default('Active')
                ->index();

            // Compensation & Sri Lanka Statutory
            $table->string('epf_number')->nullable();
            $table->string('etf_number')->nullable();
            $table->boolean('is_epf_etf_eligible')->default(true);
            $table->decimal('basic_salary', 14, 2)->default(0);
            $table->decimal('fuel_allowance', 12, 2)->default(0);
            $table->decimal('travelling_allowance', 12, 2)->default(0);
            $table->decimal('phone_allowance', 12, 2)->default(0);
            $table->decimal('other_allowance', 12, 2)->default(0);

            // Bank Details
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_account_no')->nullable();

            // Document Vault
            $table->string('nic_copy_path')->nullable();
            $table->string('appointment_letter_path')->nullable();
            $table->string('gn_certificate_path')->nullable();
            $table->string('police_clearance_path')->nullable();
            $table->string('cv_qualifications_path')->nullable();

            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('staff_leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->enum('leave_type', ['Annual', 'Casual', 'Medical', 'No_Pay', 'Maternity', 'Lieu'])->default('Annual');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('days_count', 5, 1)->default(1.0);
            $table->text('reason');
            $table->string('attachment_path')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Cancelled'])->default('Pending')->index();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_salary_advances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->date('advance_date');
            $table->decimal('amount', 14, 2);
            $table->string('deduct_in_month', 7)->index();
            $table->text('reason');
            $table->enum('status', ['Pending', 'Approved', 'Paid', 'Recovered', 'Rejected'])->default('Pending')->index();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('expense_voucher_id')->nullable()->constrained('expense_vouchers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->string('run_code')->unique();
            $table->string('payroll_month', 7)->unique();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->enum('status', ['Draft', 'Reviewed', 'Approved', 'Paid'])->default('Draft')->index();
            $table->decimal('total_gross_salary', 14, 2)->default(0);
            $table->decimal('total_employee_epf', 14, 2)->default(0);
            $table->decimal('total_employer_epf', 14, 2)->default(0);
            $table->decimal('total_employer_etf', 14, 2)->default(0);
            $table->decimal('total_net_salary', 14, 2)->default(0);
            $table->foreignId('prepared_by_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('expense_voucher_id')->nullable()->constrained('expense_vouchers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->decimal('basic_salary', 14, 2)->default(0);
            $table->decimal('fixed_allowances', 14, 2)->default(0);
            $table->decimal('commission_bonus', 14, 2)->default(0);
            $table->decimal('overtime_amount', 14, 2)->default(0);
            $table->decimal('gross_earnings', 14, 2)->default(0);
            $table->decimal('no_pay_days', 5, 1)->default(0);
            $table->decimal('no_pay_deduction', 14, 2)->default(0);
            $table->decimal('salary_advance_deduction', 14, 2)->default(0);
            $table->decimal('other_deductions', 14, 2)->default(0);
            $table->decimal('employee_epf_amount', 14, 2)->default(0);
            $table->decimal('employer_epf_amount', 14, 2)->default(0);
            $table->decimal('employer_etf_amount', 14, 2)->default(0);
            $table->decimal('net_salary', 14, 2)->default(0);
            $table->enum('payment_status', ['Pending', 'Paid'])->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_sales_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->string('target_month', 7);
            $table->unsignedInteger('target_lots_count')->default(0);
            $table->decimal('target_sales_value', 14, 2)->default(0);
            $table->decimal('target_brokerage_revenue', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['staff_profile_id', 'target_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_sales_targets');
        Schema::dropIfExists('payroll_items');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('staff_salary_advances');
        Schema::dropIfExists('staff_leaves');
        Schema::dropIfExists('staff_profiles');
    }
};
