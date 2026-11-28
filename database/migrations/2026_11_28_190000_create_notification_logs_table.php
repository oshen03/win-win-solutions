<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('channel', ['sms', 'email'])->index();
            $table->string('event_type', 80)->index();
            $table->string('recipient_name')->nullable();
            $table->string('recipient_contact')->index();
            $table->string('subject')->nullable();
            $table->text('message_body');
            $table->enum('status', ['Queued', 'Sent', 'Failed', 'Simulated'])->default('Queued')->index();
            $table->text('provider_response')->nullable();
            $table->nullableMorphs('notifiable');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
