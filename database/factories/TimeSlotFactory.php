<?php

namespace Database\Factories;

use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

class TimeSlotFactory extends Factory
{
    protected $model = TimeSlot::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('now', '+1 month');
        return [
            'doctor_id' => \App\Models\Doctor::factory(),
            'start_time' => $start,
            'end_time' => (clone $start)->modify('+30 minutes'),
            'is_available' => $this->faker->boolean(80),
        ];
    }
}
