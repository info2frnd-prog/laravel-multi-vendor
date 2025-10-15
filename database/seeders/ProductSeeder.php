<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = Vendor::all();

        foreach ($vendors as $vendor) {
            for ($i = 1; $i <= 3; $i++) {
                Product::create([
                    'name' => "Product {$i} of {$vendor->name}",
                    'price' => rand(100, 999),
                    'stock' => rand(5, 15),
                    'vendor_id' => $vendor->id,
                ]);
            }
        }
    }
}
