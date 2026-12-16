<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('promo')
            ->where('kode', 'like', 'HEMAT%')
            ->where('diskon', 5000)
            ->update(['diskon' => 5]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('promo')
            ->where('kode', 'like', 'HEMAT%')
            ->where('diskon', 5)
            ->update(['diskon' => 5000]);
    }
};
