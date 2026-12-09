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
        Schema::create('operating_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sports_center_id')->constrained('sports_centers')->onDelete('cascade');
            $table->string('day_of_week'); // Monday through Sunday
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_closed')->default(false); // Whether the center is closed on that day.
            $table->timestamps();

            $table->unique(['sports_center_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operating_hours');
    }
};
