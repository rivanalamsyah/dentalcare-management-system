<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $doctors = Doctor::all();

        if ($patients->isEmpty() || $doctors->isEmpty()) {
            return;
        }

        foreach ($patients as $patient) {
            // Create 1-3 prescriptions per patient
            for ($i = 0; $i < rand(1, 3); $i++) {
                Prescription::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctors->random()->id,
                    'medicines' => $this->getRandomMedicines(),
                    'notes' => 'Take after meals. Drink plenty of water.',
                    'date' => now()->subDays(rand(0, 60)),
                    'status' => collect(['issued', 'dispensed'])->random(),
                ]);
            }
        }
    }

    private function getRandomMedicines()
    {
        $medicines = [
            'Amoxicillin 500mg (3x1)',
            'Paracetamol 500mg (3x1)',
            'Ibuprofen 400mg (2x1)',
            'Mefenamic Acid 500mg (3x1)',
            'Vitamin C 500mg (1x1)',
            'Ciprofloxacin 500mg (2x1)',
            'Metronidazole 500mg (3x1)'
        ];

        // Pick 2-3 random medicines and join them
        $selected = collect($medicines)->random(rand(2, 3))->implode(', ');
        return $selected;
    }
}
