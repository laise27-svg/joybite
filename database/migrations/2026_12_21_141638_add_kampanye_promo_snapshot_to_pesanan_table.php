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
            $table->unsignedInteger('id_kampanye_promo')->nullable()->after('diskon_promo');
            $table->string('kode_kampanye_promo', 50)->nullable()->after('id_kampanye_promo');
            $table->decimal('diskon_kampanye', 12, 2)->default(0)->after('kode_kampanye_promo');
            $table->foreign('id_kampanye_promo')
                ->references('id_kampanye_promo')
                ->on('kampanye_promo')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['id_kampanye_promo']);
            $table->dropColumn(['id_kampanye_promo', 'kode_kampanye_promo', 'diskon_kampanye']);
        });
    }
};
