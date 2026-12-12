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
        Schema::create('technician_teams', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // Tim Alpha, Tim Bravo, Tim Charlie
    $table->string('leader_name');
    $table->string('vehicle_plate')->nullable();
    $table->string('specialty')->nullable();
    $table->boolean('is_available')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technician_teams');
    }
};
