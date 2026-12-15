<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'no_hp' => fake()->numerify('08##########'),
            'role' => 'pembeli',
        ];
    }

    /**
     * State for a seller account.
     */
    public function penjual(): static
    {
        return $this->state(fn (): array => ['role' => 'penjual']);
    }

    /**
     * State for an admin account.
     */
    public function admin(): static
    {
        return $this->state(fn (): array => ['role' => 'admin']);
    }
}
