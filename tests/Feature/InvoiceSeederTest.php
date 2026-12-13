<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Shipment;
use Database\Seeders\InvoiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_seeder_creates_its_sample_shipment_and_invoice_when_rerun(): void
    {
        $this->seed(InvoiceSeeder::class);
        $this->seed(InvoiceSeeder::class);

        $shipment = Shipment::where('house_bl_number', 'HBL-MBL-26041')->firstOrFail();
        $invoice = Invoice::where('invoice_number', 'MBL-GST-2026-0041')->firstOrFail();

        $this->assertDatabaseCount('shipments', 1);
        $this->assertDatabaseCount('invoices', 1);
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'shipment_id' => $shipment->id,
            'type' => 'gst',
            'total' => '147500.00',
        ]);
    }
}
