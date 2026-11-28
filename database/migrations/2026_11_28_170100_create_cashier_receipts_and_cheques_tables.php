<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no')->unique();
            $table->date('receipt_date')->index();
            $table->enum('receipt_type', [
                'Reservation_Deposit',
                'Outright_Settlement',
                'EP_Rental',
                'Brokerage_Commission',
                'Legal_Survey_Fee',
                'Other',
            ])->default('Reservation_Deposit');

            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('project_reservation_id')->nullable()->constrained('project_reservations')->nullOnDelete();
            $table->foreignId('brokerage_commission_id')->nullable()->constrained('brokerage_commissions')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();

            $table->string('payer_name');
            $table->string('payer_nic')->nullable();
            $table->string('payer_phone')->nullable();

            $table->decimal('amount', 14, 2);
            $table->enum('payment_method', ['Cash', 'Bank_Transfer', 'Cheque', 'Card'])->default('Cash');
            $table->string('bank_account_label')->nullable();
            $table->string('bank_reference')->nullable();

            $table->boolean('stamp_duty_applicable')->default(false);
            $table->decimal('stamp_duty_fee', 8, 2)->default(0.00);

            $table->enum('status', ['Posted', 'Pending_Clearance', 'Reversed', 'Cancelled'])->default('Posted')->index();
            $table->foreignId('received_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reversed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reversal_reason')->nullable();
            $table->json('reversal_snapshot_json')->nullable();
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('cheque_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_receipt_id')->constrained('payment_receipts')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('cheque_no')->index();
            $table->string('bank_name');
            $table->string('branch_name')->nullable();
            $table->date('cheque_date')->index();
            $table->decimal('amount', 14, 2);

            $table->enum('status', ['Received', 'Deposited', 'Cleared', 'Bounced'])->default('Received')->index();
            $table->date('deposit_date')->nullable();
            $table->date('cleared_date')->nullable();
            $table->date('bounced_date')->nullable();
            $table->text('bounce_reason')->nullable();
            $table->decimal('bank_charges', 10, 2)->default(0.00);
            $table->foreignId('handled_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cheque_registers');
        Schema::dropIfExists('payment_receipts');
    }
};
