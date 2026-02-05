<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            PatientSeeder::class,
            AppointmentSeeder::class,
            InventorySeeder::class,
            InvoiceSeeder::class,
            PrescriptionSeeder::class,
            // New Seeders
            MedicalRecordSeeder::class,
            // TimeSlotSeeder::class,
            // StockMovementSeeder::class,
            // PaymentSeeder::class,
        ]);
    }
}
