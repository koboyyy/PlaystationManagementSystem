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
        Schema::create('playstations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ps')->unique();
            $table->string('nama_ps');
            $table->string('tipe'); // PS3, PS4, PS5
            $table->decimal('tarif_per_jam', 15, 2);
            $table->string('status')->default('Tersedia'); // Tersedia, Digunakan, Maintenance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};
