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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_number')->unique(); // ISP-2026-001
    $table->string('customer_name');
    $table->string('customer_phone');
    $table->string('branch')->default('Kota Tangerang');
    $table->string('property_type')->default('Rumah Tinggal');
    $table->decimal('property_multiplier', 3, 2)->default(1.00);
    $table->date('scheduled_date')->nullable();
    $table->string('voucher_code')->nullable();
    $table->unsignedBigInteger('subtotal')->default(0);
    $table->unsignedBigInteger('discount')->default(0);
    $table->unsignedBigInteger('total_amount')->default(0);
    $table->enum('status', ['Baru Masuk', 'Jadwal Survei', 'On Progress', 'Selesai', 'Batal'])->default('Baru Masuk');
    $table->enum('payment_status', ['Belum Bayar', 'DP 50%', 'Lunas'])->default('Belum Bayar');
    $table->foreignId('technician_team_id')->nullable()->constrained()->nullOnDelete();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
