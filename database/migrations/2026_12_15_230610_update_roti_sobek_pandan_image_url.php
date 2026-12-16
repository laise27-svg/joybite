<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const IMAGE_URL = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR7bTMS7WGD5YvEgD54xjkRpJakYOXVOaF5B_Wge2LkLg&s=10';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('produk')
            ->where('nama_produk', 'Roti Sobek Pandan')
            ->where('gambar', 'cromboloni.jpg')
            ->update(['gambar' => self::IMAGE_URL]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('produk')
            ->where('nama_produk', 'Roti Sobek Pandan')
            ->where('gambar', self::IMAGE_URL)
            ->update(['gambar' => 'cromboloni.jpg']);
    }
};
