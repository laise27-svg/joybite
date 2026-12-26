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
        Schema::create('kampanye_promo', function (Blueprint $table) {
            $table->increments('id_kampanye_promo');
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->string('kode', 50)->unique();
            $table->decimal('diskon', 5, 2);
            $table->date('mulai_pada');
            $table->date('berakhir_pada');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kampanye_promo');
    }
};
