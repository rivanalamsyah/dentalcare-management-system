<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DentalSupply;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        DentalSupply::factory()->count(15)->create();
    }
}
