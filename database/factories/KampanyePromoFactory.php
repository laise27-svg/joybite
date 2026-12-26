<?php

namespace Database\Factories;

use App\Models\KampanyePromo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KampanyePromo>
 */
class KampanyePromoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->words(3, true),
            'deskripsi' => fake()->sentence(),
            'kode' => strtoupper(fake()->unique()->bothify('PROMO####')),
            'diskon' => fake()->randomFloat(2, 1, 50),
            'mulai_pada' => today()->subDay()->toDateString(),
            'berakhir_pada' => today()->addDays(7)->toDateString(),
            'aktif' => true,
        ];
    }
}
