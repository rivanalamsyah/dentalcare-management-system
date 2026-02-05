<?php

namespace Database\Factories;

use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicalRecordFactory extends Factory
{
    protected $model = MedicalRecord::class;

    public function definition(): array
    {
        return [
            'patient_id' => \App\Models\Patient::factory(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'visit_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'diagnosis' => $this->faker->sentence(),
            'treatment_plan' => $this->faker->paragraph(),
            'notes' => $this->faker->paragraph(),
        ];
    }
}
