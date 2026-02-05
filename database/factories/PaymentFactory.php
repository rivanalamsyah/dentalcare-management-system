<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => \App\Models\Invoice::factory(),
            'amount' => $this->faker->randomFloat(2, 50, 1000),
            'method' => $this->faker->randomElement(['cash', 'credit_card', 'insurance']),
            'paid_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'transaction_id' => $this->faker->uuid(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
