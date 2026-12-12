<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_number',
    'customer_name',
    'customer_phone',
    'service_id',
    'quantity',
    'unit_price',
    'total_price',
    'status',
    'payment_status',
    'notes',
    'received_at',
    'estimated_completed_at',
    'completed_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Get the laundry service associated with the order.
     *
     * @return BelongsTo<Service, Order>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Scope a query by search keyword, order status, and payment status.
     *
     * @param  Builder<Order>  $query
     * @param  array{search?: string|null, status?: string|null, payment?: string|null}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $query->where(function (Builder $subQuery) use ($search): void {
                $subQuery
                    ->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $status = $filters['status'] ?? null;

        if (is_string($status) && OrderStatus::tryFrom($status) !== null) {
            $query->where('status', $status);
        }

        $payment = $filters['payment'] ?? null;

        if (is_string($payment) && PaymentStatus::tryFrom($payment) !== null) {
            $query->where('payment_status', $payment);
        }
    }

    /**
     * Get aggregate order counts grouped by workflow stage.
     *
     * @return array{total: int, in_progress: int, ready: int, completed: int, cancelled: int}
     */
    public static function statusSummary(): array
    {
        $counts = static::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $countFor = static function (array $statuses) use ($counts): int {
            return (int) collect($statuses)->sum(
                fn (OrderStatus $status): int => (int) $counts->get($status->value, 0),
            );
        };

        return [
            'total' => (int) $counts->sum(),
            'in_progress' => $countFor([
                OrderStatus::Received,
                OrderStatus::Washing,
                OrderStatus::Drying,
                OrderStatus::Ironing,
            ]),
            'ready' => $countFor([OrderStatus::Ready]),
            'completed' => $countFor([OrderStatus::Completed]),
            'cancelled' => $countFor([OrderStatus::Cancelled]),
        ];
    }

    /**
     * Format the total price in Indonesian Rupiah.
     */
    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Format the unit price in Indonesian Rupiah.
     */
    public function formattedUnitPrice(): string
    {
        return 'Rp '.number_format($this->unit_price, 0, ',', '.');
    }

    /**
     * Format the order quantity with its service unit.
     */
    public function formattedQuantity(): string
    {
        $value = number_format((float) $this->quantity, 2, '.', '');
        $formatted = rtrim(rtrim($value, '0'), '.');
        $unit = $this->service?->unit->shortLabel();

        return $unit === null ? $formatted : "{$formatted} {$unit}";
    }

    /**
     * Determine whether an in-progress order has passed its estimated finish time.
     */
    public function isOverdue(): bool
    {
        return $this->status->isInProgress()
            && $this->estimated_completed_at !== null
            && $this->estimated_completed_at->isPast();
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
            'total_price' => 'integer',
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'received_at' => 'datetime',
            'estimated_completed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
