<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'appointment_id' => Appointment::factory(),
            'invoice_number' => fake()->unique()->bothify('INV-#######'),
            'amount' => fake()->randomFloat(2, 50, 1000),
            'paid_amount' => 0,
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
        ];
    }

    public function paid(): Factory
    {
        return $this->state(function (array $attributes) {
            $amount = $attributes['amount'] ?? fake()->randomFloat(2, 50, 1000);
            return [
                'paid_amount' => $amount,
                'status' => 'paid',
                'paid_at' => now(),
            ];
        });
    }
}
