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

        $additionalShipments = [
            [
                'shipment' => [
                    'mbl_number' => 'CMAU260042173',
                    'house_bl_number' => 'HBL-MBL-26042',
                    'port_of_loading' => 'Port Klang',
                    'origin' => 'Malaysia',
                    'etd' => now()->subDays(2)->toDateString(),
                    'eta' => now()->addDays(8)->toDateString(),
                    'product_description' => 'Apparel and home textiles, export packed',
                    'carrier' => 'CMA CGM',
                    'warehouse' => 'North Port Logistics Hub',
                    'warehouse_address' => 'Port Klang, Selangor',
                    'transporter' => 'Meridian Freight Services',
                    'consignee' => 'Meridian Homeware Sdn. Bhd.',
                    'status' => 'in_transit',
                ],
                'event' => [
                    'status' => 'in_transit',
                    'location' => 'Port Klang',
                    'description' => 'Vessel departed Port Klang.',
                    'occurred_at' => now()->subDays(2),
                ],
            ],
            [
                'shipment' => [
                    'mbl_number' => 'COSU260043508',
                    'house_bl_number' => 'HBL-MBL-26043',
                    'port_of_loading' => 'Port of Shanghai',
                    'origin' => 'China',
                    'etd' => now()->subDays(14)->toDateString(),
                    'eta' => now()->subDays(2)->toDateString(),
                    'product_description' => 'Machinery parts, crated for ocean transport',
                    'carrier' => 'COSCO Shipping',
                    'warehouse' => 'Westport Distribution Centre',
                    'warehouse_address' => 'Port Klang, Selangor',
                    'transporter' => 'BlueRoute Logistics',
                    'consignee' => 'Harbor Industrial Supplies Sdn. Bhd.',
                    'status' => 'arrived',
                ],
                'event' => [
                    'status' => 'arrived',
                    'location' => 'Port Klang',
                    'description' => 'Shipment arrived at the destination port.',
                    'occurred_at' => now()->subDays(2),
                ],
            ],
        ];

        foreach ($additionalShipments as $shipmentData) {
            $additionalShipment = Shipment::firstOrCreate(
                ['house_bl_number' => $shipmentData['shipment']['house_bl_number']],
                $shipmentData['shipment'],
            );

            if (! $additionalShipment->events()->exists()) {
                $additionalShipment->events()->create([
                    ...$shipmentData['event'],
                    'user_id' => User::query()->where('email', 'admin@mbl.test')->value('id'),
                ]);
            }
        }
    }
}
