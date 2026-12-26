<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->sentence(),
            'gambar' => 'strawberrycheesecake.jpg',
            'link_url' => '/pembeli/promo',
            'urutan' => 0,
            'mulai_pada' => null,
            'berakhir_pada' => null,
            'aktif' => true,
        ];
    }
}
