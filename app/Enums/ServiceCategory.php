<?php

namespace App\Enums;

enum ServiceCategory: string
{
    case Kiloan = 'kiloan';
    case Satuan = 'satuan';
    case Setrika = 'setrika';
    case Khusus = 'khusus';

    /**
     * Get the human-readable label for the category.
     */
    public function label(): string
    {
        return match ($this) {
            self::Kiloan => 'Cuci Kiloan',
            self::Satuan => 'Laundry Satuan',
            self::Setrika => 'Setrika Saja',
            self::Khusus => 'Perawatan Khusus',
        };
    }
}
