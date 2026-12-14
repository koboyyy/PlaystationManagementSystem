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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('playstation_id')->constrained('playstations')->onDelete('cascade');
            $table->dateTime('jam_mulai');
            $table->dateTime('jam_selesai')->nullable();
            $table->decimal('durasi', 8, 2); // in hours
            $table->decimal('total_bayar', 15, 2)->default(0);
            $table->string('status')->default('Berjalan'); // Berjalan, Selesai
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
