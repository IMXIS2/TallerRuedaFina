<?php

namespace Database\Factories;

use App\Models\Quotation;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Quotation>
 */
class QuotationFactory extends Factory
{
    protected $model = Quotation::class;

    public function definition(): array
    {
        $amount = fake()->numberBetween(5000, 33000);
        return [
            'user_id' => User::factory(),
            'vehicle_id' => Vehicle::factory(),
            'problem_description' => fake()->sentence(8),
            'amount' => $amount,
            'status' => fake()->randomElement(['pending','approved','rejected']),
        ];
    }
}
