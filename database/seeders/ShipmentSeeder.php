<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    /**
     * Seed a sample shipment and its first tracking event.
     */
    public function run(): void
    {
        $shipment = Shipment::firstOrCreate(
            ['house_bl_number' => 'HBL-MBL-26041'],
            [
                'mbl_number' => 'MAEU260041982',
                'port_of_loading' => 'Port of Singapore',
                'origin' => 'Singapore',
                'etd' => now()->subDays(3)->toDateString(),
                'eta' => now()->addDays(12)->toDateString(),
                'product_description' => 'Consumer electronics, palletized and export packed',
                'carrier' => 'Maersk Line',
                'warehouse' => 'Westport Distribution Centre',
                'warehouse_address' => 'Lot 8, Jalan FZ 1, 42000 Port Klang, Selangor',
                'transporter' => 'BlueRoute Logistics',
                'consignee' => 'Northstar Retail Sdn. Bhd.',
                'status' => 'in_transit',
            ],
        );

        if (! $shipment->events()->exists()) {
            $shipment->events()->create([
                'user_id' => User::query()->where('email', 'admin@mbl.test')->value('id'),
                'status' => $shipment->status,
                'location' => 'Port of Singapore',
                'description' => 'Vessel departed. Shipment is in transit.',
                'occurred_at' => now()->subDays(3),
            ]);
        }
    }
}
