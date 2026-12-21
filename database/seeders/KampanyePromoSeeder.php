<?php

namespace Database\Seeders;

use App\Models\KampanyePromo;
use Illuminate\Database\Seeder;

class KampanyePromoSeeder extends Seeder
{
    public function run(): void
    {
        KampanyePromo::firstOrCreate(
            ['kode' => 'JOYBITE12'],
            [
                'judul' => 'Promo JoyBite 12.12',
                'deskripsi' => 'Diskon spesial untuk semua produk JoyBite.',
                'diskon' => 12,
                'mulai_pada' => today()->toDateString(),
                'berakhir_pada' => today()->addMonth()->toDateString(),
                'aktif' => true,
            ],
        );
    }
}
