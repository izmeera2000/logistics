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

        $additionalInvoices = [
            [
                'invoice_number' => 'MBL-GST-2026-0042',
                'house_bl_number' => 'HBL-MBL-26042',
                'type' => 'gst',
                'gstin' => 'M9876543210',
                'issue_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(28)->toDateString(),
                'subtotal' => 48000,
                'tax_rate' => 18,
                'tax_amount' => 8640,
                'total' => 56640,
                'status' => 'paid',
                'notes' => 'Freight and export handling charges.',
            ],
            [
                'invoice_number' => 'MBL-GST-2026-0043',
                'house_bl_number' => 'HBL-MBL-26043',
                'type' => 'tax',
                'gstin' => 'H2468135790',
                'issue_date' => now()->subDays(1)->toDateString(),
                'due_date' => now()->addDays(29)->toDateString(),
                'subtotal' => 68000,
                'tax_rate' => 18,
                'tax_amount' => 12240,
                'total' => 80240,
                'status' => 'unpaid',
                'notes' => 'Ocean freight and destination handling charges.',
            ],
        ];

        foreach ($additionalInvoices as $invoiceData) {
            $shipment = Shipment::query()
                ->where('house_bl_number', $invoiceData['house_bl_number'])
                ->firstOrFail();

            unset($invoiceData['house_bl_number']);

            Invoice::firstOrCreate(
                ['invoice_number' => $invoiceData['invoice_number']],
                [
                    ...$invoiceData,
                    'shipment_id' => $shipment->id,
                    'bill_to' => $shipment->consignee,
                ],
            );
        }
    }
}
