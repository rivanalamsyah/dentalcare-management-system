<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MedicalRecordSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $patients = Patient::all();
        $doctors = Doctor::all();

        if ($patients->isEmpty() || $doctors->isEmpty()) {
            return;
        }

        foreach ($patients as $patient) {
            // Create 2-4 records for each patient
            $count = rand(2, 4);
            for ($i = 0; $i < $count; $i++) {
                MedicalRecord::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctors->random()->id,
                    'visit_date' => $faker->dateTimeBetween('-1 year', 'now'),
                    'diagnosis' => $faker->randomElement([
                        'Caries dentis pada gigi 36',
                        'Gingivitis marginalis kronis',
                        'Pulpitis ireversibel gigi 11',
                        'Pecah tambalan gigi 24',
                        'Impaksi molar ketiga 38',
                        'Pemeriksaan rutin berkala',
                    ]),
                    'treatment' => $faker->randomElement([
                        'Odontektomi',
                        'Restorasi resin komposit',
                        'Scaling dan polishing',
                        'Ekstraksi gigi transmukoal',
                        'Perawatan saluran akar kunjungan pertama',
                        'Aplikasi topikal fluoride',
                    ]),
                    'notes' => $faker->sentence(10),
                ]);
            }
        }
    }
}
