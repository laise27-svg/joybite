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
        Schema::create('banner', function (Blueprint $table) {
            $table->increments('id_banner');
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255);
            $table->string('link_url', 2048)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->date('mulai_pada')->nullable();
            $table->date('berakhir_pada')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner');
    }
};
