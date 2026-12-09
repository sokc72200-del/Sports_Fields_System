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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('facility_id')->constrained('facilities')->onDelete('cascade');
            $table->string('booking_reference')->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('booking_channel')->default('web'); // web, mobile, admin
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->string('status')->default('pending'); // pending, confirmed, cancelled, completed
            $table->dateTime('hold_expires_at')->nullable(); // When a booking hold expires.
            $table->dateTime('confirmed_at')->nullable(); // When the booking was confirmed.
            $table->dateTime('cancelled_at')->nullable(); // When the booking was cancelled.
            $table->text('cancellation_reason')->nullable(); // Reason for cancellation.
            $table->text('notes')->nullable(); // Additional notes about the booking.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
