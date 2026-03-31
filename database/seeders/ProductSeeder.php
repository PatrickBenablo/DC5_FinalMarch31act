<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();

        // Generate 50 products across all suppliers
        $suppliers = Supplier::all();
        $productNames = [
            'Laptop Pro', 'Mouse Wireless', 'Keyboard Mech', 'Monitor 27in', 'SSD 1TB', 'RAM 16GB',
            'Headphones Noise-Cancel', 'Tablet Premium', 'Smartphone Ultra', 'Camera DSLR',
            'Printer Laser', 'Scanner Flatbed', 'Webcam HD', 'Speakers Bluetooth', 'Hard Drive External',
            'USB Hub', 'Power Bank', 'Charger Fast', 'Cable HDMI', 'Case Laptop',
            // ... more names for variety
        ];
        $descriptions = [
            'High-performance device', 'Ergonomic accessory', 'Premium quality', 'Professional grade',
            'Fast and reliable', 'Compact design', 'Wireless connectivity', 'Long battery life',
        ];

        for ($i = 0; $i < 50; $i++) {
            $supplier = $suppliers->random();
            Product::create([
                'name' => $productNames[array_rand($productNames)] . ' #' . ($i + 1),
                'description' => $descriptions[array_rand($descriptions)],
                'price' => rand(10, 2000) + (rand(0, 99) / 100),
                'supplier_id' => $supplier->id,
            ]);
        }
    }
}

