<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code')->unique();

            // Personal & KYC
            $table->enum('title', ['Mr', 'Mrs', 'Ms', 'Dr', 'Rev', 'Company'])->default('Mr');
            $table->string('full_name');
            $table->string('name_with_initials')->nullable();
            $table->string('nic_or_passport')->unique();
            $table->string('tin_number')->nullable();
            $table->date('date_of_birth')->nullable();

            // Contact
            $table->string('phone_primary')->index();
            $table->string('phone_secondary')->nullable();
            $table->string('phone_whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->text('permanent_address');
            $table->text('correspondence_address')->nullable();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->string('city')->nullable();

            // Employment / Profile
            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->decimal('monthly_income', 14, 2)->nullable();

            // Joint Buyer / Nominee
            $table->string('co_buyer_name')->nullable();
            $table->string('co_buyer_nic')->nullable();
            $table->string('co_buyer_phone')->nullable();
            $table->string('co_buyer_relationship')->nullable();

            // KYC Document Vault
            $table->string('nic_front_path')->nullable();
            $table->string('nic_back_path')->nullable();
            $table->string('billing_proof_path')->nullable();

            // CRM Meta
            $table->enum('customer_type', ['Individual', 'Corporate', 'Overseas_Sri_Lankan'])->default('Individual');
            $table->enum('lead_source', ['Website', 'Facebook', 'Walk_In', 'Referral', 'ikman_lk', 'Field_Officer'])->default('Walk_In');
            $table->enum('status', ['Prospect', 'Active_Buyer', 'Completed', 'Blacklisted'])->default('Prospect');
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('brokerage_leads', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('property_id')->constrained('customers')->nullOnDelete();
        });

        Schema::table('project_reservations', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('lot_id')->constrained('customers')->nullOnDelete();
        });

        Schema::table('customer_letters', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });

        Schema::table('deed_transfers', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('reservation_id')->constrained('customers')->nullOnDelete();
        });

        Schema::table('easy_payment_schedules', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('reservation_id')->constrained('customers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('easy_payment_schedules', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::table('deed_transfers', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::table('customer_letters', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->foreign('customer_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('project_reservations', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::table('brokerage_leads', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::dropIfExists('customers');
    }
};
