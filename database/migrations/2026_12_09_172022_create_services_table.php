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
        Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('category'); // Pest Control, Termite Control, Cleaning Service, Facility & Manpower
    $table->string('unit')->default('m²'); // m² atau Personil
    $table->unsignedBigInteger('rate'); // Tarif dasar
    $table->integer('min_qty')->default(50);
    $table->string('badge')->nullable();
    $table->boolean('has_warranty')->default(false);
    $table->decimal('rating', 2, 1)->default(4.9);
    $table->integer('projects_count')->default(0);
    $table->string('icon')->default('fa-bug');
    $table->string('gradient')->default('from-sky-500 to-blue-600');
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    });
 }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
