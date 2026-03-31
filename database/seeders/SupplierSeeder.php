<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            ['name' => 'TechCorp', 'email' => 'tech@corp.com', 'phone' => '123-456-7890', 'address' => '123 Tech St'],
            ['name' => 'GadgetHub', 'email' => 'gadgets@hub.com', 'phone' => '098-765-4321', 'address' => '456 Gadget Ave'],
            ['name' => 'SupplyMax', 'email' => 'supply@max.com', 'phone' => '555-123-4567', 'address' => '789 Supply Rd'],
            ['name' => 'InnoTech', 'email' => 'info@innotech.com', 'phone' => '111-222-3333', 'address' => '101 Inno Blvd'],
            ['name' => 'PrimeParts', 'email' => 'parts@prime.com', 'phone' => '444-555-6666', 'address' => '202 Prime Way'],
            ['name' => 'ElectroSource', 'email' => 'electro@source.com', 'phone' => '777-888-9999', 'address' => '303 Electro Ln'],
            ['name' => 'WidgetWorld', 'email' => 'widgets@world.com', 'phone' => '222-333-4444', 'address' => '404 Widget Dr'],
            ['name' => 'GearGenius', 'email' => 'gear@genius.com', 'phone' => '666-777-8888', 'address' => '505 Gear Pl'],
            ['name' => 'Provisions Inc', 'email' => 'pro@inc.com', 'phone' => '333-444-5555', 'address' => '606 Prov St'],
            ['name' => 'EliteEquipment', 'email' => 'elite@equip.com', 'phone' => '999-000-1111', 'address' => '707 Elite Ave'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}

