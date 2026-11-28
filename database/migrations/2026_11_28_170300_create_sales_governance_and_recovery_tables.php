<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_reservations', function (Blueprint $table) {
            $table->decimal('current_payment', 15, 2)->default(0)->after('down_payment_paid');
            $table->enum('discount_approval_status', ['Not_Required', 'Pending', 'Approved', 'Rejected'])
                ->default('Not_Required')
                ->after('discount_reason');
            $table->foreignId('discount_approved_by_id')
                ->nullable()
                ->after('discount_approval_status')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('discount_approved_at')->nullable()->after('discount_approved_by_id');
            $table->text('discount_rejection_reason')->nullable()->after('discount_approved_at');
            $table->date('agreement_signed_at')->nullable()->after('status');
            $table->string('agreement_no')->nullable()->unique()->after('agreement_signed_at');
        });

        Schema::create('reservation_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_reservation_id')->constrained('project_reservations')->cascadeOnDelete();
            $table->enum('action_type', ['Cancellation_Refund', 'Resale_Transfer'])->default('Cancellation_Refund');
            $table->decimal('total_paid_amount', 14, 2)->default(0);
            $table->decimal('non_refundable_forfeited', 14, 2)->default(0);
            $table->decimal('admin_fee_deducted', 14, 2)->default(0);
            $table->decimal('net_refundable_or_transfer_amount', 14, 2)->default(0);
            $table->foreignId('new_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('new_reservation_id')->nullable()->constrained('project_reservations')->nullOnDelete();
            $table->text('reason');
            $table->enum('status', ['Pending_Approval', 'Approved', 'Completed'])->default('Completed');
            $table->foreignId('processed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('recovery_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('easy_payment_schedule_id')->constrained('easy_payment_schedules')->cascadeOnDelete();
            $table->foreignId('project_reservation_id')->nullable()->constrained('project_reservations')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('logged_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('contact_method', ['Call', 'WhatsApp', 'Site_Visit', 'SMS', 'Office_Visit'])->default('Call');
            $table->enum('outcome', ['Promised_To_Pay', 'No_Answer', 'Disputed', 'Refused', 'Partial_Paid'])->default('Promised_To_Pay');
            $table->decimal('promised_amount', 14, 2)->nullable();
            $table->date('promised_date')->nullable();
            $table->date('next_follow_up_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recovery_logs');
        Schema::dropIfExists('reservation_cancellations');

        Schema::table('project_reservations', function (Blueprint $table) {
            $table->dropForeign(['discount_approved_by_id']);
            $table->dropColumn([
                'current_payment',
                'discount_approval_status',
                'discount_approved_by_id',
                'discount_approved_at',
                'discount_rejection_reason',
                'agreement_signed_at',
                'agreement_no',
            ]);
        });
    }
};
