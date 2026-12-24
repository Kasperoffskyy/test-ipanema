<?php

namespace App\Enums;

enum BookingFormat: string
{
    case Individual = 'individual';
    case Group = 'group';

    public function label(): string
    {
        return match ($this) {
            self::Individual => 'Индивидуальный',
            self::Group => 'Групповой',
        };
    }
}
