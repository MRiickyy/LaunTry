<?php

namespace App\Enums;

enum DiscountType: string
{
    case Fixed = 'fixed';
    case Percent = 'percent';

    /**
     * Get the human-readable label for the discount type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Nominal (Rp)',
            self::Percent => 'Persen (%)',
        };
    }
}
