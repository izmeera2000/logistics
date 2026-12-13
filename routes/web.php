<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)
        ->middleware('permission:view dashboard')
        ->name('dashboard');

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->middleware('permission:view shipments')->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->middleware('permission:manage shipments')->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->middleware('permission:manage shipments')->name('shipments.store');
    Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])
        ->middleware('permission:manage shipments')->name('shipments.edit');
    Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])
        ->middleware('permission:manage shipments')->name('shipments.update');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->middleware('permission:view shipments')->name('shipments.show');
    Route::post('/shipments/{shipment}/events', [ShipmentController::class, 'storeEvent'])
        ->middleware('permission:manage shipments')->name('shipments.events.store');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])
        ->middleware('permission:manage shipments')->name('shipments.destroy');

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->middleware('permission:view invoices')->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->middleware('permission:manage invoices')->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->middleware('permission:manage invoices')->name('invoices.store');
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])
        ->middleware('permission:manage invoices')->name('invoices.edit');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])
        ->middleware('permission:manage invoices')->name('invoices.update');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])
        ->middleware('permission:manage invoices')->name('invoices.destroy');

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:manage users')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:manage users')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:manage users')->name('users.store');
});
