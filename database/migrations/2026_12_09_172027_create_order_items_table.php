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
        Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->cascadeOnDelete();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->integer('length')->nullable();
    $table->integer('width')->nullable();
    $table->integer('qty'); // Luas m² atau jumlah personil
    $table->string('unit');
    $table->unsignedBigInteger('rate_snapshot'); // Tarif saat transaksi terjadi
    $table->unsignedBigInteger('subtotal');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
