<?php

namespace Database\Seeders;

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
            ['name' => 'Khoo Hooi Ping', 'password' => Hash::make('password')],
        );
        if ($admin->name !== 'Khoo Hooi Ping') {
            $admin->name = 'Khoo Hooi Ping';
            $admin->save();
        }
        $admin->syncRoles(['admin']);

        $this->call([
            ShipmentSeeder::class,
            InvoiceSeeder::class,
        ]);
    }
}
