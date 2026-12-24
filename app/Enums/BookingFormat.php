<?php

namespace App\Enums;

/** Формат записи: индивидуальный (1 клиент) или групповой (до capacity). */
enum BookingFormat: string
{
    case Individual = 'individual';
    case Group = 'group';

    /** Название формата для интерфейса. */
    public function label(): string
    {
        return match ($this) {
            self::Individual => 'Индивидуальный',
            self::Group => 'Групповой',
        };
    }
}
