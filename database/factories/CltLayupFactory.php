<?php

namespace Database\Factories;

use App\Enums\LayupStatus;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayupFactory extends Factory
{
    protected $model = CltLayup::class;

    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'name' => fake()->words(2, true),
            'thickness' => fake()->randomElement(['100mm', '140mm', '240mm']),
            'ply_count' => fake()->randomElement([3, 5, 7]),
            'species_grade' => fake()->randomElement(['Spruce / No. 2', 'Pine / C24']),
            'revision' => 'Rev '.fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(LayupStatus::values()),
        ];
    }
}
