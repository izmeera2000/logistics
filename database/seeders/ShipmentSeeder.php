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

        $carriers = ['Maersk Line', 'CMA CGM', 'COSCO Shipping', 'Evergreen Marine'];
        $origins = [
            ['port' => 'Port of Shanghai', 'country' => 'China'],
            ['port' => 'Port Klang', 'country' => 'Malaysia'],
            ['port' => 'Port of Singapore', 'country' => 'Singapore'],
            ['port' => 'Port of Busan', 'country' => 'South Korea'],
            ['port' => 'Port of Yokohama', 'country' => 'Japan'],
        ];
        $consignees = [
            'Meridian Homeware Sdn. Bhd.',
            'Harbor Industrial Supplies Sdn. Bhd.',
            'Pacific Trading Sdn. Bhd.',
            'Summit Electronics Sdn. Bhd.',
            'Crescent Manufacturing Sdn. Bhd.',
        ];
        $statuses = ['in_transit', 'arrived', 'delayed', 'delivered'];

        foreach (range(44, 93) as $sequence) {
            $status = $statuses[$sequence % count($statuses)];
            $origin = $origins[$sequence % count($origins)];

            if (in_array($status, ['arrived', 'delivered'], true)) {
                $eta = now()->subDays(1 + ($sequence % 6));
                $etd = $eta->copy()->subDays(4 + ($sequence % 12));
            } else {
                $etd = now()->subDays(2 + ($sequence % 8));
                $eta = now()->addDays(3 + ($sequence % 14));
            }

            $shipmentData = [
                'mbl_number' => sprintf('MSCU260%06d', $sequence),
                'house_bl_number' => sprintf('HBL-MBL-26%03d', $sequence),
                'port_of_loading' => $origin['port'],
                'origin' => $origin['country'],
                'etd' => $etd->toDateString(),
                'eta' => $eta->toDateString(),
                'product_description' => 'Commercial freight shipment '.$sequence,
                'carrier' => $carriers[$sequence % count($carriers)],
                'warehouse' => 'Westport Distribution Centre',
                'warehouse_address' => 'Port Klang, Selangor',
                'transporter' => 'BlueRoute Logistics',
                'consignee' => $consignees[$sequence % count($consignees)],
                'status' => $status,
            ];

            $additionalShipment = Shipment::firstOrCreate(
                ['house_bl_number' => $shipmentData['house_bl_number']],
                $shipmentData,
            );

            if (! $additionalShipment->events()->exists()) {
                $additionalShipment->events()->create([
                    'user_id' => User::query()->where('email', 'admin@mbl.test')->value('id'),
                    'status' => $status,
                    'location' => $origin['port'],
                    'description' => 'Shipment milestone recorded.',
                    'occurred_at' => now()->subDays($sequence % 7),
                ]);
            }
        }
    }
}
