<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use Carbon\Carbon;
use Faker\Factory as Faker;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        $doctors = Doctor::all();
        $patients = Patient::all();
        $services = Service::all();
        
        if ($doctors->isEmpty() || $patients->isEmpty()) {
            return;
        }

        // 1. Past Appointments (Last 30 Days) - Mostly Completed
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::today()->subDays(rand(1, 30));
            $this->createRandomAppointment($date, $doctors, $patients, $services, 'completed');
        }

        // 2. Today's Appointments
        for ($i = 0; $i < 5; $i++) {
            $this->createRandomAppointment(Carbon::today(), $doctors, $patients, $services, 'confirmed');
        }

        // 3. Future Appointments (Next 14 Days)
        for ($i = 0; $i < 15; $i++) {
            $date = Carbon::today()->addDays(rand(1, 14));
            $this->createRandomAppointment($date, $doctors, $patients, $services, 'pending');
        }
    }

    private function createRandomAppointment($date, $doctors, $patients, $services, $status)
    {
        $faker = Faker::create('id_ID');
        
        // Random time between 09:00 and 17:00
        $hour = rand(9, 17);
        $minute = rand(0, 1) * 30; // 00 or 30
        $scheduledAt = $date->copy()->setTime($hour, $minute);

        $appointment = Appointment::create([
            'patient_id' => $patients->random()->id,
            'doctor_id' => $doctors->random()->id,
            'service_id' => $services->isNotEmpty() ? $services->random()->id : null,
            'scheduled_at' => $scheduledAt,
            'status' => $status,
            'notes' => $faker->sentence,
        ]);
    }
}
