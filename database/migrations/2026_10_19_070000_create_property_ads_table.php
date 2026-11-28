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
        Schema::create('property_ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Land Sale'); // 'House for Sale', 'Land Sale', 'Commercial', 'Hotel / Resort', 'Featured'
            $table->string('badge')->nullable(); // e.g. 'Featured', 'Hot Deal', 'Prime Location', 'Clear Sinnakkara Deed'
            $table->string('aspect_ratio')->default('portrait'); // 'portrait' (4:3/3:4), 'square' (1:1)
            $table->string('image_path');
            $table->string('price_text')->nullable(); // e.g. 'Rs. 13.5M', 'Rs. 320,000 / Perch'
            $table->decimal('perches', 8, 2)->nullable();
            $table->integer('beds')->nullable();
            $table->integer('baths')->nullable();
            $table->string('location')->nullable(); // e.g. 'Kotiyakumbura, Kegalle'
            $table->text('google_maps_url')->nullable();
            $table->text('description')->nullable();
            $table->string('contact_phone')->default('+94742586690');
            $table->string('whatsapp_number')->default('94742586690');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_ads');
    }
};
