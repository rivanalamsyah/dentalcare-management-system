<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+2 months');
        
        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'service_id' => Service::factory(),
            'scheduled_at' => $startDate,
            'start_time' => null,
            'end_time' => null,
            'status' => 'scheduled',
            'notes' => fake()->sentence(),
        ];
    }

    public function past(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'scheduled_at' => fake()->dateTimeBetween('-2 months', 'now'),
                'status' => 'completed',
            ];
        });
    }
}
