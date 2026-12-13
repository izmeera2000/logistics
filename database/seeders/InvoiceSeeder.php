<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Shipment;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Seed a sample invoice linked to the sample shipment.
     */
    public function run(): void
    {
        if (! Shipment::query()->where('house_bl_number', 'HBL-MBL-26041')->exists()) {
            $this->call(ShipmentSeeder::class);
        }

        $shipment = Shipment::query()
            ->where('house_bl_number', 'HBL-MBL-26041')
            ->firstOrFail();

        Invoice::firstOrCreate(
            ['invoice_number' => 'MBL-GST-2026-0041'],
            [
                'type' => 'gst',
                'shipment_id' => $shipment->id,
                'bill_to' => $shipment->consignee,
                'gstin' => 'C1234567890',
                'issue_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(28)->toDateString(),
                'subtotal' => 125000,
                'tax_rate' => 18,
                'tax_amount' => 22500,
                'total' => 147500,
                'status' => 'unpaid',
                'notes' => 'Freight and destination handling charges.',
            ],
        );
    }
}
