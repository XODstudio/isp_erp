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
        Schema::create('inventories', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique(); // CHM-01
    $table->string('name');
    $table->string('category');
    $table->integer('stock')->default(0);
    $table->integer('min_stock')->default(10);
    $table->string('unit'); // Botol, Jerigen, Kg, Unit
    $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
