<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::firstOrCreate(
            ['judul' => 'Selamat datang di JoyBite'],
            [
                'deskripsi' => 'Temukan promo dan dessert favoritmu.',
                'gambar' => 'strawberrycheesecake.jpg',
                'link_url' => '/pembeli/promo',
                'urutan' => 0,
                'aktif' => true,
            ],
        );
    }
}
