<?php

namespace Tests\Feature;

use App\Models\Shipment;
use Database\Seeders\ShipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_shipment_seeder_creates_one_sample_shipment_and_tracking_event_when_rerun(): void
    {
        $this->seed(ShipmentSeeder::class);
        $this->seed(ShipmentSeeder::class);

        $shipment = Shipment::where('house_bl_number', 'HBL-MBL-26041')->firstOrFail();

        $this->assertDatabaseCount('shipments', 1);
        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'mbl_number' => 'MAEU260041982',
            'consignee' => 'Northstar Retail Sdn. Bhd.',
        ]);
        $this->assertDatabaseCount('shipment_events', 1);
        $this->assertDatabaseHas('shipment_events', [
            'shipment_id' => $shipment->id,
            'status' => 'in_transit',
            'description' => 'Vessel departed. Shipment is in transit.',
        ]);
    }
}
