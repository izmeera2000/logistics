<?php

namespace Tests\Feature;

use App\Models\Shipment;
use Database\Seeders\ShipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_shipment_seeder_creates_sample_shipments_and_tracking_events_when_rerun(): void
    {
        $this->seed(ShipmentSeeder::class);
        $this->seed(ShipmentSeeder::class);

        $shipment = Shipment::where('house_bl_number', 'HBL-MBL-26041')->firstOrFail();

        $this->assertDatabaseCount('shipments', 53);
        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'mbl_number' => 'MAEU260041982',
            'consignee' => 'Northstar Retail Sdn. Bhd.',
        ]);
        $this->assertDatabaseHas('shipments', [
            'house_bl_number' => 'HBL-MBL-26044',
        ]);
        $this->assertDatabaseHas('shipments', [
            'house_bl_number' => 'HBL-MBL-26093',
        ]);
        $this->assertDatabaseCount('shipment_events', 53);
        $this->assertDatabaseHas('shipment_events', [
            'shipment_id' => $shipment->id,
            'status' => 'in_transit',
            'description' => 'Vessel departed. Shipment is in transit.',
        ]);
    }
}
