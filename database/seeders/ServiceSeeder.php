<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Konsultasi Dokter Gigi', 'price' => 150000, 'duration_minutes' => 30, 'description' => 'Konsultasi awal untuk pemeriksaan kesehatan gigi dan mulut.'],
            ['name' => 'Pembersihan Karang Gigi (Scaling)', 'price' => 350000, 'duration_minutes' => 45, 'description' => 'Membersihkan plak dan karang gigi yang menumpuk.'],
            ['name' => 'Tambal Gigi (Filling)', 'price' => 400000, 'duration_minutes' => 45, 'description' => 'Menambal gigi berlubang dengan bahan komposit berkualitas.'],
            ['name' => 'Cabut Gigi (Ekstraksi)', 'price' => 500000, 'duration_minutes' => 60, 'description' => 'Pencabutan gigi yang rusak atau bermasalah.'],
            ['name' => 'Perawatan Saluran Akar', 'price' => 1500000, 'duration_minutes' => 90, 'description' => 'Perawatan untuk menyelamatkan gigi yang terinfeksi parah.'],
            ['name' => 'Pemutihan Gigi (Bleaching)', 'price' => 2500000, 'duration_minutes' => 60, 'description' => 'Prosedur estetika untuk memutihkan warna gigi.'],
            ['name' => 'Pemasangan Crown Gigi', 'price' => 3000000, 'duration_minutes' => 120, 'description' => 'Mahkota tiruan untuk melapisi gigi yang rusak.'],
            ['name' => 'Pemasangan Kawat Gigi (Behel)', 'price' => 5000000, 'duration_minutes' => 120, 'description' => 'Perawatan ortodonti untuk merapikan susunan gigi.'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}
