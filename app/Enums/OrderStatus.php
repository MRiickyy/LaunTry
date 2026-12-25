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
     * Get the color tone used to represent the status in the UI.
     */
    public function tone(): string
    {
        return match ($this) {
            self::Received => 'slate',
            self::Washing => 'sky',
            self::Drying => 'amber',
            self::Ironing => 'violet',
            self::Ready => 'emerald',
            self::Completed => 'teal',
            self::Cancelled => 'rose',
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

    /**
     * Determine whether the status closes the order workflow.
     */
    public function isTerminal(): bool
    {
        return $this === self::Completed || $this === self::Cancelled;
    }

    /**
     * Get the next step in the normal laundry workflow.
     */
    public function next(): ?self
    {
        $stages = self::workflow();
        $index = array_search($this, $stages, true);

        if ($index === false || ! isset($stages[$index + 1])) {
            return null;
        }

        return $stages[$index + 1];
    }

    /**
     * Get the label for the one-tap action that advances to the next step.
     */
    public function nextActionLabel(): ?string
    {
        return match ($this->next()) {
            self::Washing => 'Mulai Cuci',
            self::Drying => 'Keringkan',
            self::Ironing => 'Setrika',
            self::Ready => 'Siap Diambil',
            self::Completed => 'Selesaikan',
            default => null,
        };
    }

    /**
     * Get every status this status may transition to.
     *
     * Forward movement may skip stages, but completed and cancelled orders are
     * final and statuses never move backwards.
     *
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        if ($this->isTerminal()) {
            return [];
        }

        $stages = self::workflow();
        $index = array_search($this, $stages, true);

        if ($index === false) {
            return [];
        }

        $forwardStages = array_slice($stages, $index + 1);
        $forwardStages[] = self::Cancelled;

        return $forwardStages;
    }

    /**
     * Determine whether the status may change to the given status.
     */
    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * Get the ordered workflow stages before cancellation is considered.
     *
     * @return array<int, self>
     */
    private static function workflow(): array
    {
        return [
            self::Received,
            self::Washing,
            self::Drying,
            self::Ironing,
            self::Ready,
            self::Completed,
        ];
    }
}
