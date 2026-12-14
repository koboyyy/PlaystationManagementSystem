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
        Schema::table('playstations', function (Blueprint $table) {
            $table->unsignedBigInteger('tv_id')->nullable()->after('status');
            $table->foreign('tv_id')->references('id')->on('tvs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('playstations', function (Blueprint $table) {
            $table->dropForeign(['tv_id']);
            $table->dropColumn('tv_id');
        });
    }
};
