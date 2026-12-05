<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'item_id' => null,
            'type' => fake()->randomElement(['lost', 'found']),
            'location' => fake()->randomElement(['Perpustakaan', 'Kantin', 'Parkiran', 'Ruang Kelas']),
            'incident_date' => fake()->dateTimeBetween('-1 month')->format('Y-m-d'),
            'description' => 'Contoh laporan barang di lingkungan kampus.',
            'status' => 'pending',
        ];
    }
}