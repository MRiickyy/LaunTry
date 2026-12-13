<?php

namespace App\Models;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'name',
    'category',
    'unit',
    'price',
    'estimated_hours',
    'min_quantity',
    'description',
    'is_active',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * Get the order items that use this service.
     *
     * @return HasMany<OrderItem, Service>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope a query to only include active services.
     *
     * @param  Builder<Service>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query by search keyword, category, and active status.
     *
     * @param  Builder<Service>  $query
     * @param  array{search?: string|null, category?: string|null, status?: string|null}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $query->where(function (Builder $subQuery) use ($search): void {
                $subQuery
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $category = $filters['category'] ?? null;

        if (is_string($category) && ServiceCategory::tryFrom($category) !== null) {
            $query->where('category', $category);
        }

        $status = $filters['status'] ?? null;

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }
    }

    /**
     * Get aggregate service counts by active status.
     *
     * @return array{total: int, active: int, inactive: int}
     */
    public static function statusSummary(): array
    {
        $row = static::query()
            ->selectRaw('COUNT(*) as total_count, COALESCE(SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END), 0) as active_count')
            ->first();

        $total = (int) ($row?->total_count ?? 0);
        $active = (int) ($row?->active_count ?? 0);

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
        ];
    }

    /**
     * Format the unit price in Indonesian Rupiah.
     */
    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    /**
     * Format the estimated processing time cleanly.
     */
    public function formattedDuration(): string
    {
        if ($this->estimated_hours >= 24 && $this->estimated_hours % 24 === 0) {
            return ($this->estimated_hours / 24).' hari';
        }

        return $this->estimated_hours.' jam';
    }

    /**
     * Format minimum order quantity without trailing zero decimals.
     */
    public function formattedMinQuantity(): string
    {
        $value = number_format((float) $this->min_quantity, 2, '.', '');

        return rtrim(rtrim($value, '0'), '.');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ServiceCategory::class,
            'unit' => ServiceUnit::class,
            'price' => 'integer',
            'estimated_hours' => 'integer',
            'min_quantity' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
