<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    public const TYPES = [
        'gst' => 'GST invoice',
        'tax' => 'Tax invoice',
        'payment' => 'Payment invoice',
        'debit' => 'Debit invoice',
    ];

    protected $fillable = [
        'invoice_number',
        'type',
        'shipment_id',
        'bill_to',
        'gstin',
        'issue_date',
        'due_date',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'unpaid' && $this->due_date?->isBefore(today())) {
            return 'overdue';
        }

        return $this->status;
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
