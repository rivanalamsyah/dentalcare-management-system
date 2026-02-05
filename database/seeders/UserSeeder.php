<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Admin
        User::firstOrCreate(
            ['email' => 'admin@dental.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // 2. Doctors (Indonesian Names)
        $doctors = [
            ['name' => 'Drg. Budi Santoso', 'email' => 'budi@dental.com', 'spec' => 'Dokter Gigi Umum', 'phone' => '081234567891'],
            ['name' => 'Drg. Siti Aminah', 'email' => 'siti@dental.com', 'spec' => 'Ortodontis', 'phone' => '081234567892'],
            ['name' => 'Drg. Andi Pratama', 'email' => 'andi@dental.com', 'spec' => 'Bedah Mulut', 'phone' => '081234567893'],
            ['name' => 'Drg. Rina Hartati', 'email' => 'rina@dental.com', 'spec' => 'Dokter Gigi Anak', 'phone' => '081234567894'],
            ['name' => 'Drg. Joko Susilo', 'email' => 'joko@dental.com', 'spec' => 'Periodontis', 'phone' => '081234567895'],
        ];

        foreach ($doctors as $doc) {
            $user = User::firstOrCreate(
                ['email' => $doc['email']],
                [
                    'name' => $doc['name'],
                    'password' => Hash::make('password'),
                    'role' => 'doctor',
                    'phone' => $doc['phone'],
                ]
            );

            if (!$user->doctor) {
                Doctor::create([
                    'user_id' => $user->id,
                    'specialization' => $doc['spec'],
                    'license_number' => 'SIP-' . $faker->numerify('####/##/####'),
                    'experience_years' => $faker->numberBetween(5, 20),
                    'is_active' => true,
                    'availability_schedule' => json_encode(['Mon', 'Tue', 'Wed', 'Thu', 'Fri']),
                ]);
            }
        }

        // 3. One Specific Patient
        $patientUser = User::firstOrCreate(
            ['email' => 'pasien@dental.com'],
            [
                'name' => 'Bambang Pamungkas',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => '081298765432',
            ]
        );

        if (!$patientUser->patient) {
            Patient::create([
                'user_id' => $patientUser->id,
                'name' => $patientUser->name,
                'email' => $patientUser->email,
                'phone' => $patientUser->phone,
                'date_of_birth' => '1990-01-01',
                'gender' => 'male',
                'address' => 'Jl. Sudirman No. 1, Jakarta',
            ]);
        }
    }
}
