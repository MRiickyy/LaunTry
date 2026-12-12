<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Received = 'received';
    case Washing = 'washing';
    case Drying = 'drying';
    case Ironing = 'ironing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Get the human-readable label for the order status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Received => 'Diterima',
            self::Washing => 'Dicuci',
            self::Drying => 'Dikeringkan',
            self::Ironing => 'Disetrika',
            self::Ready => 'Siap Diambil',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /**
     * Determine whether the order is still being processed.
     */
    public function isInProgress(): bool
    {
        return in_array($this, [
            self::Received,
            self::Washing,
            self::Drying,
            self::Ironing,
        ], true);
    }
}
