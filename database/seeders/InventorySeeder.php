<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing inventories
        DB::table('inventories')->truncate();

        // Create inventory for each product with random quantity (0-100)
        Product::chunk(50, function ($products) {
            foreach ($products as $product) {
                Inventory::create([
                    'product_id' => $product->id,
                    'quantity' => rand(0, 100),
                ]);
            }
        });
    }
}

