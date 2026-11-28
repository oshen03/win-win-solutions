<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('project_reservations')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('letter_type'); // Advance_1st, EP_1st, Fence_Letter, 1st_Reminder, 2nd_Reminder, Notice_Of_Termination, Termination_Letter, Resale_Letter
            $table->string('reference_no')->unique();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->foreignId('issued_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('content_payload')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('deed_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('lot_id')->constrained('project_lots')->cascadeOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('project_reservations')->nullOnDelete();
            $table->date('instruction_received_date')->nullable();

            // Stamp Fees
            $table->decimal('stamp_payable_amount', 15, 2)->default(0);
            $table->decimal('stamp_paid_amount', 15, 2)->default(0);
            $table->date('stamp_request_date')->nullable();
            $table->date('stamp_paid_date')->nullable();

            // Deed Execution
            $table->string('assigned_lawyer')->nullable();
            $table->date('deed_date')->nullable();
            $table->string('deed_no')->nullable();
            $table->string('daybook_no')->nullable();
            $table->date('lr_submission_date')->nullable();
            $table->date('lr_registered_date')->nullable();
            $table->string('registered_folio_no')->nullable();
            $table->foreignId('registered_by_staff_id')->nullable()->constrained('users')->nullOnDelete();

            // Handover Details
            $table->string('handover_method')->nullable(); // Hand_Delivery, Registered_Post, Call_Collection
            $table->date('handover_date')->nullable();
            $table->foreignId('issued_by_staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('received_by_name')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deed_transfers');
        Schema::dropIfExists('customer_letters');
    }
};
