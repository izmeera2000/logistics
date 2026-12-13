<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'view shipments',
            'manage shipments',
            'view invoices',
            'manage invoices',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'admin' => $permissions,
            'operations' => ['view dashboard', 'view shipments', 'manage shipments'],
            'finance' => ['view dashboard', 'view shipments', 'view invoices', 'manage invoices'],
            'viewer' => ['view dashboard', 'view shipments', 'view invoices'],
        ];

        foreach ($roles as $name => $rolePermissions) {
            Role::findOrCreate($name, 'web')
                ->syncPermissions($rolePermissions);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@mbl.test'],
            ['name' => 'MBL Administrator', 'password' => Hash::make('password')],
        );
        $admin->syncRoles(['admin']);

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
                'user_id' => $admin->id,
                'status' => $shipment->status,
                'location' => 'Port of Singapore',
                'description' => 'Vessel departed. Shipment is in transit.',
                'occurred_at' => now()->subDays(3),
            ]);
        }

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
