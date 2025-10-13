<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plate' => strtoupper(fake()->bothify('???###')),
            'brand' => fake()->randomElement(['Toyota','Honda','Ford','Chevrolet','Nissan','Hyundai','Kia']),
            'model' => fake()->randomElement(['Corolla','Civic','Focus','Cruze','Sentra','Elantra','Rio']),
            'year' => fake()->numberBetween(2000, 2025),
            'vin' => strtoupper(fake()->bothify('#########????#####')),
        ];
    }
}
