<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'specialization' => fake()->randomElement(['General Dentist', 'Orthodontist', 'Pediatric Dentist', 'Oral Surgeon']),
            'license_number' => fake()->unique()->numerify('LIC-#####'),
            'bio' => fake()->paragraph(),
            'experience_years' => fake()->numberBetween(1, 40),
            'is_active' => true,
            'availability_schedule' => json_encode([
                'monday' => ['09:00-17:00'],
                'tuesday' => ['09:00-17:00'],
                'wednesday' => ['09:00-17:00'],
                'thursday' => ['09:00-17:00'],
                'friday' => ['09:00-16:00'],
            ]),
        ];
    }
}
