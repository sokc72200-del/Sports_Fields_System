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
        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->string('event_reference')->unique();
            $table->string('event_type');
            $table->string('processing_status')->default('pending'); // pending, processed, failed
            $table->timestamp('received_at')->nullable(); // When the webhook event was received.
            $table->timestamp('processed_at')->nullable(); // When the webhook event was processed.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_events');
    }
};
