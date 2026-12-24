<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Arrayable;

/** Слот расписания: время начала, всего мест и сколько занято. */
final readonly class Slot implements Arrayable
{
    /**
     * Создаёт слот.
     *
     * @param  CarbonImmutable  $startsAt  время начала слота
     * @param  int  $seats  всего мест
     * @param  int  $taken  занято мест
     */
    public function __construct(
        public CarbonImmutable $startsAt,
        public int $seats,
        public int $taken,
    ) {}

    /**
     * Сколько мест ещё свободно.
     *
     * @return int
     */
    public function free(): int
    {
        return max(0, $this->seats - $this->taken);
    }

    /**
     * Можно ли записаться в этот слот.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        return $this->free() > 0;
    }

    /**
     * Слот в виде массива для Vue-компонента SlotPicker.
     *
     * @return array{value: string, time: string, free: int, seats: int}
     */
    public function toArray(): array
    {
        return [
            'value' => $this->startsAt->format('Y-m-d H:i'),
            'time' => $this->startsAt->format('H:i'),
            'free' => $this->free(),
            'seats' => $this->seats,
        ];
    }
}
