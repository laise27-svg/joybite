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
        Schema::table('pesanan', function (Blueprint $table) {
            $table->unsignedInteger('id_promo')->nullable()->after('total_harga');
            $table->string('kode_promo', 50)->nullable()->after('id_promo');
            $table->decimal('diskon_promo', 12, 2)->default(0)->after('kode_promo');
            $table->foreign('id_promo')
                ->references('id_promo')
                ->on('promo')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['id_promo']);
            $table->dropColumn(['id_promo', 'kode_promo', 'diskon_promo']);
        });
    }
};
