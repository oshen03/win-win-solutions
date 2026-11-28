<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('easy_payment_schedules', function (Blueprint $table) {
            $table->string('loan_number')->nullable()->unique()->after('id');
            $table->foreignId('reservation_id')->nullable()->after('lot_id')->constrained('project_reservations')->nullOnDelete();
            $table->date('start_date')->nullable()->after('monthly_rental');
            $table->decimal('delay_interest_rate_pct', 5, 2)->default(2.00)->after('start_date');
            $table->string('status')->default('Active')->after('delay_interest_rate_pct');
        });

        Schema::create('loan_repayment_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('easy_payment_schedule_id')->constrained('easy_payment_schedules')->cascadeOnDelete();
            $table->foreignId('loan_account_id')->nullable()->constrained('project_reservations')->nullOnDelete();
            $table->unsignedInteger('instalment_number');
            $table->decimal('scheduled_rental', 15, 2)->default(0);
            $table->decimal('scheduled_capital', 15, 2)->default(0);
            $table->decimal('scheduled_interest', 15, 2)->default(0);
            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->unsignedInteger('delay_days')->default(0);
            $table->decimal('delay_interest_charged', 15, 2)->default(0);
            $table->decimal('delay_interest_paid', 15, 2)->default(0);
            $table->decimal('capital_paid', 15, 2)->default(0);
            $table->decimal('interest_paid', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->string('receipt_no')->nullable();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('Pending'); // Pending, Partial, Paid
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayment_entries');

        Schema::table('easy_payment_schedules', function (Blueprint $table) {
            $table->dropForeign(['reservation_id']);
            $table->dropColumn([
                'loan_number',
                'reservation_id',
                'start_date',
                'delay_interest_rate_pct',
                'status',
            ]);
        });
    }
};
