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
    Schema::create('alternatives', function (Blueprint $table) {
        $table->id();
        $table->string('vehicle_name');
        $table->decimal('vehicle_price', 12, 2);
        $table->decimal('battery_capacity', 10, 2);
        $table->integer('range_km');
        $table->integer('horsepower');
        $table->integer('seating_capacity');
        $table->integer('charging_time');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alternatives');
    }
};
