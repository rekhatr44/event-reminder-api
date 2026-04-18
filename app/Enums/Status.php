<?php

namespace App\Enums;

enum Status: string
{
    case PENDING   = 'pending';
    case DONE      = 'done';
    case CANCELLED = 'cancelled';


    public static function getAll(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Human readable label
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING   => 'Pending',
            self::DONE      => 'Done',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isDone(): bool
    {
        return $this === self::DONE;
    }

    public function isCancelled(): bool
    {
        return $this === self::CANCELLED;
    }

}