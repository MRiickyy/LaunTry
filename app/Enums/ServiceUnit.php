<?php

namespace App\Enums;

enum ServiceUnit: string
{
    case Kg = 'kg';
    case Pcs = 'pcs';
    case Meter = 'meter';
    case Set = 'set';

    /**
     * Get the human-readable label for the unit.
     */
    public function label(): string
    {
        return match ($this) {
            self::Kg => 'Kilogram (kg)',
            self::Pcs => 'Potong (pcs)',
            self::Meter => 'Meter (m)',
            self::Set => 'Set',
        };
    }

    /**
     * Get the short unit suffix for price and quantity display.
     */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Kg => 'kg',
            self::Pcs => 'pcs',
            self::Meter => 'm',
            self::Set => 'set',
        };
    }
}
