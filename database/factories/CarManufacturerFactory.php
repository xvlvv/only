<?php

namespace Database\Factories;

use App\Models\CarManufacturer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarManufacturer>
 */
class CarManufacturerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word
        ];
    }
}
