<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_payout_splits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brokerage_commission_id')->constrained('brokerage_commissions')->cascadeOnDelete();
            $table->enum('recipient_type', ['Company', 'Listing_Officer', 'Closing_Officer', 'Introducer']);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('external_recipient_name')->nullable();
            $table->decimal('split_pct', 5, 2);
            $table->decimal('payout_amount', 14, 2);
            $table->enum('status', ['Pending', 'Approved', 'Paid'])->default('Pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_payout_splits');
    }
};
