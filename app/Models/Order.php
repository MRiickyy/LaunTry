<?php

namespace App\Models;

use App\Enums\DiscountType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'order_number',
    'customer_id',
    'subtotal',
    'discount_type',
    'discount_value',
    'discount_amount',
    'delivery_fee',
    'total_price',
    'paid_amount',
    'status',
    'payment_status',
    'notes',
    'received_at',
    'estimated_completed_at',
    'completed_at',
    'cancelled_at',
    'cancellation_reason',
    'created_by',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Get the customer that placed the order.
     *
     * @return BelongsTo<Customer, Order>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the service items that belong to the order.
     *
     * @return HasMany<OrderItem, Order>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the user that created the order.
     *
     * @return BelongsTo<User, Order>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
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
                    ->orWhereHas('customer', function (Builder $customerQuery) use ($search): void {
                        $customerQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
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
     * Generate the next sequential receipt number for the given date.
     */
    public static function generateOrderNumber(?Carbon $date = null): string
    {
        $date ??= now();
        $prefix = 'LDY-'.$date->format('Ymd').'-';

        $sequence = static::query()
            ->where('order_number', 'like', "{$prefix}%")
            ->count() + 1;

        $orderNumber = $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

        while (static::query()->where('order_number', $orderNumber)->exists()) {
            $sequence++;
            $orderNumber = $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
        }

        return $orderNumber;
    }

    /**
     * Format the total price in Indonesian Rupiah.
     */
    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Get the outstanding amount that has not been paid yet.
     */
    public function remainingAmount(): int
    {
        return max($this->total_price - $this->paid_amount, 0);
    }

    /**
     * Format the outstanding amount in Indonesian Rupiah.
     */
    public function formattedRemaining(): string
    {
        return 'Rp '.number_format($this->remainingAmount(), 0, ',', '.');
    }

    /**
     * Summarize the order items for compact listings.
     */
    public function itemsSummary(): string
    {
        $firstItem = $this->items->first();

        if ($firstItem === null) {
            return 'Belum ada item';
        }

        $summary = $firstItem->service_name.' · '.$firstItem->formattedQuantity();
        $extraItems = $this->items->count() - 1;

        return $extraItems > 0 ? "{$summary} +{$extraItems} lainnya" : $summary;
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
            'subtotal' => 'integer',
            'discount_type' => DiscountType::class,
            'discount_value' => 'integer',
            'discount_amount' => 'integer',
            'delivery_fee' => 'integer',
            'total_price' => 'integer',
            'paid_amount' => 'integer',
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'received_at' => 'datetime',
            'estimated_completed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }
}
