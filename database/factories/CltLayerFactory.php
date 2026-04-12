<?php

namespace Database\Factories;

use App\Enums\LayerAngle;
use App\Enums\LayerGrade;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayerFactory extends Factory
{
    protected $model = CltLayer::class;

    public function definition(): array
    {
        return [
            'clt_layup_id' => CltLayup::factory(),
            'layer_order' => fake()->numberBetween(1, 7),
            'thickness' => fake()->randomFloat(2, 20, 60),
            'width' => fake()->randomFloat(2, 80, 220),
            'angle' => fake()->randomElement([LayerAngle::Longitudinal->value, LayerAngle::Transverse->value]),
            'grade' => fake()->randomElement(LayerGrade::values()),
        ];
    }
}
