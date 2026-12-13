<?php

namespace App\Models;

use App\Enums\ServiceUnit;
use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'service_id',
    'service_name',
    'unit',
    'quantity',
    'unit_price',
    'subtotal',
])]
class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    /**
     * Get the order that owns the item.
     *
     * @return BelongsTo<Order, OrderItem>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the service referenced by the item.
     *
     * @return BelongsTo<Service, OrderItem>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Format the quantity with its unit snapshot.
     */
    public function formattedQuantity(): string
    {
        $value = number_format((float) $this->quantity, 2, '.', '');
        $formatted = rtrim(rtrim($value, '0'), '.');
        $unit = ServiceUnit::tryFrom($this->unit);

        return $unit === null ? "{$formatted} {$this->unit}" : "{$formatted} {$unit->shortLabel()}";
    }

    /**
     * Get the short label for the stored unit snapshot.
     */
    public function unitLabel(): string
    {
        return ServiceUnit::tryFrom($this->unit)?->shortLabel() ?? $this->unit;
    }

    /**
     * Format the unit price in Indonesian Rupiah.
     */
    public function formattedUnitPrice(): string
    {
        return 'Rp '.number_format($this->unit_price, 0, ',', '.');
    }

    /**
     * Format the item subtotal in Indonesian Rupiah.
     */
    public function formattedSubtotal(): string
    {
        return 'Rp '.number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'integer',
            'subtotal' => 'integer',
        ];
    }
}
