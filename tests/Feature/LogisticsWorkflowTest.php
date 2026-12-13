<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogisticsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_create_a_shipment_with_bills_and_logistics_details(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('shipments.store'), [
            'mbl_number' => 'MASTER-100',
            'house_bl_number' => 'HOUSE-100',
            'port_of_loading' => 'Port of Singapore',
            'origin' => 'Singapore',
            'etd' => '2026-12-10',
            'eta' => '2026-12-20',
            'product_description' => 'Palletized electronics',
            'carrier' => 'Ocean Carrier',
            'warehouse' => 'Central Warehouse',
            'warehouse_address' => '10 Logistics Way',
            'transporter' => 'Road Transport Co',
            'consignee' => 'Example Consignee',
            'status' => 'in_transit',
        ]);

        $response->assertRedirect(route('shipments.index'));
        $this->assertDatabaseHas('shipments', [
            'house_bl_number' => 'HOUSE-100',
            'mbl_number' => 'MASTER-100',
            'consignee' => 'Example Consignee',
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Recent shipments')
            ->assertSee('HOUSE-100')
            ->assertSee('operationsActivityChart')
            ->assertSee('shipmentStatusChart')
            ->assertSee('RM ');
        $this->actingAs($admin)->get(route('invoices.index'))->assertOk();
        $this->assertDatabaseHas('shipment_events', [
            'shipment_id' => Shipment::where('house_bl_number', 'HOUSE-100')->value('id'),
            'status' => 'in_transit',
            'description' => 'Shipment record created.',
        ]);
    }

    public function test_shipment_eta_can_be_recorded_before_an_etd_is_known(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();

        $this->actingAs($admin)->post(route('shipments.store'), [
            'mbl_number' => 'MASTER-ETA-ONLY',
            'house_bl_number' => 'HOUSE-ETA-ONLY',
            'port_of_loading' => 'Port Klang',
            'origin' => 'Shenzhen, China',
            'eta' => now()->addWeek()->toDateString(),
            'product_description' => '6 pallets of sample goods',
            'consignee' => 'Example Sdn. Bhd.',
            'status' => 'in_transit',
        ])->assertRedirect(route('shipments.index'));

        $this->assertDatabaseHas('shipments', [
            'house_bl_number' => 'HOUSE-ETA-ONLY',
            'etd' => null,
        ]);
    }

    public function test_seeded_admin_can_sign_in(): void
    {
        $this->seed();

        $this->post(route('login.store'), [
            'email' => 'admin@mbl.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_seeder_updates_existing_admin_name_without_changing_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Old Admin Name',
            'email' => 'admin@mbl.test',
            'password' => 'existing-password',
        ]);

        $this->seed();

        $admin->refresh();
        $this->assertSame('Khoo Hooi Ping', $admin->name);
        $this->assertTrue(Hash::check('existing-password', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_viewer_can_read_shipments_but_cannot_manage_them(): void
    {
        $this->seed();
        $viewer = User::factory()->create();
        $viewer->assignRole('viewer');
        Shipment::create([
            'mbl_number' => 'MASTER-READ',
            'house_bl_number' => 'HOUSE-READ',
            'port_of_loading' => 'Port of Singapore',
            'origin' => 'Singapore',
            'product_description' => 'Read-only test cargo',
            'consignee' => 'Example Consignee',
            'status' => 'in_transit',
        ]);

        $this->actingAs($viewer)->get(route('shipments.index'))->assertOk();
        $this->actingAs($viewer)->get(route('shipments.create'))->assertForbidden();
        $this->actingAs($viewer)->post(route('shipments.events.store', Shipment::firstOrFail()), [
            'status' => 'delivered',
            'description' => 'Delivered to consignee.',
            'occurred_at' => now()->format('Y-m-d\TH:i'),
        ])->assertForbidden();
    }

    public function test_admin_can_record_a_shipment_milestone_and_current_status(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        $this->actingAs($admin)->post(route('shipments.events.store', $shipment), [
            'status' => 'arrived',
            'location' => 'Port Klang, Selangor',
            'description' => 'Vessel arrived and container discharged at terminal.',
            'occurred_at' => now()->subHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('shipments.show', $shipment));

        $this->assertDatabaseHas('shipments', ['id' => $shipment->id, 'status' => 'arrived']);
        $this->assertDatabaseHas('shipment_events', [
            'shipment_id' => $shipment->id,
            'user_id' => $admin->id,
            'status' => 'arrived',
            'location' => 'Port Klang, Selangor',
        ]);
        $this->actingAs($admin)->get(route('shipments.show', $shipment))
            ->assertOk()
            ->assertSee('Tracking history')
            ->assertSee('Vessel arrived and container discharged at terminal.');

        $this->actingAs($admin)->post(route('shipments.events.store', $shipment), [
            'status' => 'in_transit',
            'location' => 'Singapore',
            'description' => 'Earlier departure scan received from the carrier.',
            'occurred_at' => now()->subDays(4)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('shipments.show', $shipment));

        $this->assertDatabaseHas('shipments', ['id' => $shipment->id, 'status' => 'arrived']);
    }

    public function test_invoice_tax_and_total_are_calculated_when_saved(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('invoices.store'), [
            'invoice_number' => 'MBL-TAX-TEST-1',
            'type' => 'tax',
            'bill_to' => 'Example Consignee',
            'gstin' => '27AAAAA0000A1Z5',
            'issue_date' => '2026-12-13',
            'due_date' => '2027-01-13',
            'subtotal' => '1000.00',
            'tax_rate' => '18',
            'status' => 'unpaid',
        ]);

        $response->assertRedirect(route('invoices.index'));
        $this->assertDatabaseHas('invoices', [
            'invoice_number' => 'MBL-TAX-TEST-1',
            'tax_amount' => '180.00',
            'total' => '1180.00',
        ]);
    }

    public function test_overdue_unpaid_invoices_are_labelled_without_rewriting_the_stored_status(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();
        $invoice = Invoice::create([
            'invoice_number' => 'MBL-OVERDUE-1',
            'type' => 'tax',
            'bill_to' => 'Example Consignee',
            'issue_date' => now()->subMonths(2)->toDateString(),
            'due_date' => now()->subDay()->toDateString(),
            'subtotal' => 100,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total' => 100,
            'status' => 'unpaid',
        ]);

        $this->actingAs($admin)->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('MBL-OVERDUE-1')
            ->assertSee('overdue');

        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'status' => 'unpaid']);
        $this->assertSame('overdue', $invoice->fresh()->effective_status);
    }

    public function test_shipment_and_invoice_forms_show_local_examples_and_ringgit(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@mbl.test')->firstOrFail();

        $this->actingAs($admin)->get(route('shipments.create'))
            ->assertOk()
            ->assertSee('MAEU123456789')
            ->assertSee('Port Klang, Malaysia')
            ->assertSee('1,200 kg gross');

        $this->actingAs($admin)->get(route('invoices.create'))
            ->assertOk()
            ->assertSee('Subtotal (RM)')
            ->assertSee('1250.00');
    }
}
