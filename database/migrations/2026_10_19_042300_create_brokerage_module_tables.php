<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('brokerage_properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('property_type', [
                'Bare Land',
                'Residential House',
                'Commercial Property',
                'Agricultural / Plantation Land',
                'Cabana / Leisure Land'
            ])->default('Bare Land');
            
            $table->string('province')->default('Sabaragamuwa');
            $table->string('district')->default('Kegalle');
            $table->string('city');
            $table->text('address')->nullable();
            $table->string('google_maps_pin')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Land Extent
            $table->decimal('extent_acres', 10, 4)->default(0);
            $table->decimal('extent_roods', 10, 4)->default(0);
            $table->decimal('extent_perches', 10, 4)->default(0);
            $table->decimal('total_extent_perches', 12, 4)->default(0);

            // Pricing
            $table->enum('price_type', ['Total Price', 'Per Perch'])->default('Total Price');
            $table->decimal('asking_price', 15, 2)->default(0);
            $table->decimal('price_per_perch', 15, 2)->nullable();

            // Legal & Survey
            $table->enum('deed_type', ['Sinnakkara', 'Bim Saviya Class 1', 'Bim Saviya Class 2', 'Special Grant', 'Other'])->default('Sinnakkara');
            $table->string('survey_plan_number')->nullable();
            $table->date('survey_date')->nullable();
            $table->string('surveyor_name')->nullable();

            // Marketing & Content
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', [
                'Draft',
                'Published',
                'Inspection Scheduled',
                'Under Negotiation',
                'Deed Signed',
                'Sold',
                'Withdrawn'
            ])->default('Draft');

            // Confidential Owner & Brokerage Agreement (Admin View Only)
            $table->string('seller_name')->nullable();
            $table->string('seller_phone')->nullable();
            $table->text('seller_address')->nullable();
            $table->string('seller_nic')->nullable();
            $table->decimal('expected_net_price', 15, 2)->default(0);
            $table->decimal('agreed_commission_pct', 5, 2)->default(3.00);
            $table->decimal('agreed_commission_fixed', 15, 2)->default(0);

            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('brokerage_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->nullable()->constrained('brokerage_properties')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->decimal('budget_min', 15, 2)->nullable();
            $table->decimal('budget_max', 15, 2)->nullable();
            $table->string('preferred_district')->nullable();
            $table->string('preferred_property_type')->nullable();
            
            $table->enum('stage', [
                'New',
                'Inspection Scheduled',
                'Negotiation',
                'Closed - Deal Won',
                'Lost'
            ])->default('New');

            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('inquiry_date')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('brokerage_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('brokerage_properties')->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('brokerage_leads')->nullOnDelete();
            $table->foreignId('agent_user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('inspection_date');
            $table->text('customer_feedback')->nullable();
            $table->enum('status', ['Scheduled', 'Completed', 'Cancelled', 'No Show'])->default('Scheduled');
            $table->timestamps();
        });

        Schema::create('brokerage_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('brokerage_properties')->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('brokerage_leads')->nullOnDelete();
            $table->foreignId('agent_user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('deal_value', 15, 2)->default(0);
            $table->decimal('commission_rate_pct', 5, 2)->default(3.00);
            $table->decimal('commission_amount', 15, 2)->default(0);
            $table->decimal('company_share', 15, 2)->default(0);
            $table->decimal('agent_share', 15, 2)->default(0);
            $table->enum('status', ['Pending', 'Invoiced', 'Paid'])->default('Pending');
            $table->string('invoice_number')->nullable();
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brokerage_commissions');
        Schema::dropIfExists('brokerage_inspections');
        Schema::dropIfExists('brokerage_leads');
        Schema::dropIfExists('brokerage_properties');
    }
};
