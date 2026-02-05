<?php

namespace Database\Factories;

use App\Models\DentalSupply;
use Illuminate\Database\Eloquent\Factories\Factory;

class DentalSupplyFactory extends Factory
{
    protected $model = DentalSupply::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'sku' => fake()->unique()->bothify('SKU-####-??'),
            'category' => fake()->randomElement(['Consumables', 'Instruments', 'Equipment']),
            'quantity' => fake()->numberBetween(0, 500),
            'unit' => fake()->randomElement(['box', 'pcs', 'bottle', 'kg']),
            'reorder_level' => fake()->numberBetween(10, 50),
            'unit_price' => fake()->randomFloat(2, 5, 200),
            'expiry_date' => fake()->dateTimeBetween('+6 months', '+2 years'),
        ];
    }
}
