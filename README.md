# MBL Logistics

Laravel logistics operations app using the supplied EasyAdmin Bootstrap theme and Spatie Laravel Permission for role-based access.

## Local setup

Requirements: PHP 8.3+, Composer, and SQLite (or configure another Laravel-supported database in `.env`).

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://logistics.test` through the configured WAMP virtual host. Alternatively, run `php artisan serve` and open `http://127.0.0.1:8000`. The seeded local administrator is Khoo Hooi Ping (`admin@mbl.test`) with password `password`. Change or remove these demo credentials before deployment.

## Features

- Session login/logout and admin-managed user accounts.
- Shipment records for MBL and House B/L, port of loading, origin, ETD/ETA, product description, carrier, warehouse and address, transporter, consignee, and status.
- Shipment tracking history with dated status/location updates and the staff member recording each update.
- GST, tax, payment, and debit invoices with GSTIN, linked shipment, issue/due dates, payment status, tax calculation, and totals.
- Dashboard charts for shipment statuses and six-month shipment/invoice trends. Amounts display in Malaysian ringgit (RM); the app timezone defaults to Asia/Kuala_Lumpur.
- Spatie roles: `admin`, `operations`, `finance`, and `viewer`. Permissions are seeded by `DatabaseSeeder`.
- Dashboard metrics for shipment and invoice activity.

Run `php artisan db:seed` to create the demo administrator, roles, permissions, and sample shipment/invoice records. Seed the sample data separately with `php artisan db:seed --class=ShipmentSeeder` or `php artisan db:seed --class=InvoiceSeeder`; the invoice seeder ensures its linked sample shipment exists.
