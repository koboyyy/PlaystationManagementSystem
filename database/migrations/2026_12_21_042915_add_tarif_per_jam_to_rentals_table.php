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
    Schema::table('rentals', function (Blueprint $table) {
        $table->decimal('tarif_per_jam', 15, 2)->nullable()->after('durasi');
    });
}

public function down(): void
{
    Schema::table('rentals', function (Blueprint $table) {
        $table->dropColumn('tarif_per_jam');
    });
}
};
