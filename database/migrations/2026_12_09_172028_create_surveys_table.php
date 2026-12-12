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
        Schema::create('surveys', function (Blueprint $table) {
    $table->id();
    $table->string('survey_number')->unique(); // SRV-2026-001
    $table->string('customer_name');
    $table->string('customer_phone');
    $table->string('service_need');
    $table->date('visit_date');
    $table->text('address');
    $table->enum('status', ['Menunggu', 'Dijadwalkan', 'Selesai'])->default('Menunggu');
    $table->foreignId('technician_team_id')->nullable()->constrained()->nullOnDelete();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
