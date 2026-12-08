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
        Schema::create('booking_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sports_center_id')->constrained('sports_centers')->onDelete('cascade');
            $table->integer('minimum_booking_minutes')->default(0);//in minutes
            $table->integer('maximum_booking_hours')->default(0);//in hours
            $table->integer('advance_booking_days')->default(0);//in days
            $table->integer('cancellation_deadline_hours')->default(0);//in hours
            $table->string('payment_expiry_minutes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_settings');
    }
};
