<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;
use Faker\Factory as Faker;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $patients = Patient::all();
        $appointments = Appointment::where('status', 'completed')->get();

        if ($patients->isEmpty()) return;

        // 1. Invoices for Completed Appointments (Likely Paid)
        foreach ($appointments as $appointment) {
            $amount = $faker->randomElement([150000, 350000, 500000, 1500000]); // Matches service prices roughly
            
            Invoice::create([
                'patient_id' => $appointment->patient_id,
                'appointment_id' => $appointment->id,
                'invoice_number' => 'INV-' . $faker->unique()->numerify('########'),
                'amount' => $amount,
                'paid_amount' => $amount,
                'status' => 'paid',
                'created_at' => $appointment->scheduled_at,
                'due_date' => $appointment->scheduled_at->copy()->addDays(7),
                'paid_at' => $appointment->scheduled_at,
            ]);
        }

        // 2. Random Pending Invoices (Recent)
        for ($i = 0; $i < 10; $i++) {
            $amount = $faker->randomElement([150000, 500000, 3000000]);
            $date = Carbon::now()->subDays(rand(1, 14));
            
            Invoice::create([
                'patient_id' => $patients->random()->id,
                'appointment_id' => null,
                'invoice_number' => 'INV-' . $faker->unique()->numerify('########'),
                'amount' => $amount,
                'paid_amount' => 0,
                'status' => 'pending',
                'created_at' => $date,
                'due_date' => $date->copy()->addDays(7),
                'paid_at' => null,
            ]);
        }
    }
}
