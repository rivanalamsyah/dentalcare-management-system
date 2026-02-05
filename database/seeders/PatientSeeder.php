<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Create 20 Random Patients
        for ($i = 0; $i < 20; $i++) {
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $gender == 'male' ? $faker->firstNameMale : $faker->firstNameFemale;
            $lastName = $faker->lastName;
            $name = $firstName . ' ' . $lastName;
            $email = strtolower($firstName . '.' . $lastName . $faker->numberBetween(1, 99) . '@email.com');

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => $faker->phoneNumber,
                'email_verified_at' => now(),
            ]);

            Patient::create([
                'user_id' => $user->id,
                'name' => $name, // Redundant but kept for schema compatibility
                'email' => $email,
                'phone' => $user->phone,
                'date_of_birth' => $faker->dateTimeBetween('-50 years', '-18 years')->format('Y-m-d'),
                'gender' => $gender,
                'address' => $faker->address,
                'blood_type' => $faker->randomElement(['A', 'B', 'AB', 'O']),
                'allergies' => $faker->optional(0.3)->sentence, // 30% chance of allergies
            ]);
        }
    }
}
