<?php

namespace Database\Factories;

use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockMovementFactory extends Factory
{
    protected $model = StockMovement::class;

    public function definition(): array
    {
        return [
            'dental_supply_id' => \App\Models\DentalSupply::factory(),
            'type' => $this->faker->randomElement(['in', 'out', 'adjustment']),
            'quantity' => $this->faker->numberBetween(1, 50),
            'reason' => $this->faker->sentence(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
