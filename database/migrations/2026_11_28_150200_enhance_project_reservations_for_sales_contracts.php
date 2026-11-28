<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_reservations', function (Blueprint $table) {
            $table->string('reservation_type')->nullable()->default('Sales')->change();

            $table->string('reservation_code')->nullable()->unique()->after('project_id');
            $table->foreignId('lot_id')->nullable()->after('reservation_code')->constrained('project_lots')->nullOnDelete();
            $table->string('sales_division')->nullable()->after('lot_id');
            $table->foreignId('sales_officer_id')->nullable()->after('sales_division')->constrained('users')->nullOnDelete();
            $table->date('reservation_date')->nullable()->after('sales_officer_id');

            // Customer Identity
            $table->string('customer_name')->nullable()->after('reservation_date');
            $table->string('customer_nic')->nullable()->after('customer_name');
            $table->string('customer_phone')->nullable()->after('customer_nic');
            $table->string('customer_email')->nullable()->after('customer_phone');
            $table->text('customer_address')->nullable()->after('customer_email');

            // Tax & Pricing
            $table->decimal('land_extent', 10, 4)->default(0)->after('extent_pcs');
            $table->decimal('perch_price', 15, 2)->default(0)->after('land_extent');
            $table->decimal('la_tax_pct', 5, 2)->default(0)->after('perch_price');
            $table->decimal('vat_pct', 5, 2)->default(15.00)->after('la_tax_pct');
            $table->decimal('other_tax', 15, 2)->default(0)->after('vat_pct');
            $table->decimal('gross_selling_price', 15, 2)->default(0)->after('other_tax');
            $table->decimal('discount_amount', 15, 2)->default(0)->after('gross_selling_price');
            $table->string('discount_reason')->nullable()->after('discount_amount');
            $table->decimal('net_selling_price', 15, 2)->default(0)->after('discount_reason');

            // Terms
            $table->string('purchase_mode')->nullable()->after('net_selling_price'); // Outright, Easy_Payment, Bank_Loan
            $table->decimal('down_payment_pct', 5, 2)->default(30.00)->after('purchase_mode');
            $table->decimal('non_refundable_deposit', 15, 2)->default(0)->after('down_payment_pct');
            $table->decimal('minimum_down_payment', 15, 2)->default(0)->after('non_refundable_deposit');
            $table->decimal('down_payment_paid', 15, 2)->default(0)->after('minimum_down_payment');
            $table->date('down_payment_due_date')->nullable()->after('down_payment_paid');
            $table->date('full_payment_due_date')->nullable()->after('down_payment_due_date');
            $table->string('status')->default('Pending')->after('full_payment_due_date'); // Pending, Confirmed, Settled, Cancelled
        });
    }

    public function down(): void
    {
        Schema::table('project_reservations', function (Blueprint $table) {
            $table->dropForeign(['lot_id']);
            $table->dropForeign(['sales_officer_id']);
            $table->dropColumn([
                'reservation_code',
                'lot_id',
                'sales_division',
                'sales_officer_id',
                'reservation_date',
                'customer_name',
                'customer_nic',
                'customer_phone',
                'customer_email',
                'customer_address',
                'land_extent',
                'perch_price',
                'la_tax_pct',
                'vat_pct',
                'other_tax',
                'gross_selling_price',
                'discount_amount',
                'discount_reason',
                'net_selling_price',
                'purchase_mode',
                'down_payment_pct',
                'non_refundable_deposit',
                'minimum_down_payment',
                'down_payment_paid',
                'down_payment_due_date',
                'full_payment_due_date',
                'status',
            ]);
        });
    }
};
