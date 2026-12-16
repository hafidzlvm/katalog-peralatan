<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('EQ-####')),
            'name' => fake()->randomElement([
                'Kursi Kantor',
                'Meja Kerja',
                'Printer Laser',
                'Laptop',
                'Lampu Meja',
                'Lemari Arsip',
            ]),
            'category_id' => Category::factory(),
            'status' => fake()->randomElement(['aktif', 'nonaktif']),
        ];
    }
}
