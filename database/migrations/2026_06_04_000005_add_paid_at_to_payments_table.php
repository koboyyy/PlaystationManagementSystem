<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('status');
        });

        DB::table('payments')
            ->where('status', 'Lunas')
            ->orderBy('id')
            ->each(function ($payment) {
                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'paid_at' => $payment->updated_at ?? $payment->created_at,
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('paid_at');
        });
    }
};
