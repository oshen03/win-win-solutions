<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no')->unique();
            $table->date('expense_date')->index();

            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('cost_category_id')->nullable()->constrained('project_cost_categories')->nullOnDelete();
            $table->foreignId('cost_item_id')->nullable()->constrained('project_cost_items')->nullOnDelete();
            $table->foreignId('brokerage_property_id')->nullable()->constrained('brokerage_properties')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();

            $table->string('vendor_name');
            $table->text('description');
            $table->decimal('amount', 14, 2);
            $table->enum('payment_method', ['Cash', 'Bank_Transfer', 'Cheque', 'Petty_Cash'])->default('Cash');
            $table->string('payment_reference')->nullable();

            $table->enum('marketing_channel', [
                'Facebook',
                'TikTok',
                'ikman_lk',
                'Banners',
                'Hoardings',
                'Hand_Bills',
                'Press',
                'Radio_TV',
                'Google_Ads',
                'Other',
            ])->nullable()->index();

            $table->string('receipt_file_path')->nullable();

            $table->enum('status', ['Draft', 'Pending_Approval', 'Approved', 'Paid', 'Rejected'])
                ->default('Pending_Approval')
                ->index();
            $table->foreignId('requested_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('paid_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_vouchers');
    }
};
