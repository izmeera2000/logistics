<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'mbl_number',
        'house_bl_number',
        'port_of_loading',
        'origin',
        'eta',
        'etd',
        'product_description',
        'carrier',
        'warehouse',
        'warehouse_address',
        'transporter',
        'consignee',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'eta' => 'date',
            'etd' => 'date',
        ];
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderByDesc('occurred_at');
    }
}
