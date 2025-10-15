<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::create([
            'name' => 'Vendor A',
            'email' => 'vendorA@example.com',
        ]);

        Vendor::create([
            'name' => 'Vendor B',
            'email' => 'vendorB@example.com',
        ]);
    }
}
