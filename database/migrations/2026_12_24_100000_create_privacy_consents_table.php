<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_consents', function (Blueprint $table): void {
            $table->id();
            $table->string('form_source', 64)->index();
            $table->nullableMorphs('subject');
            $table->string('full_name')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone', 50)->nullable()->index();
            $table->boolean('privacy_acknowledged')->default(false);
            $table->boolean('marketing_consent')->default(false)->index();
            $table->string('policy_version', 32)->index();
            $table->text('acknowledgment_text');
            $table->text('marketing_text')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('consented_at')->index();
            $table->timestamp('withdrawn_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_consents');
    }
};
