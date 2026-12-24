<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Arrayable;

final readonly class Slot implements Arrayable
{
    public function __construct(
        public CarbonImmutable $startsAt,
        public int $seats,
        public int $taken,
    ) {}

    public function free(): int
    {
        return max(0, $this->seats - $this->taken);
    }

    public function isAvailable(): bool
    {
        return $this->free() > 0;
    }

    /** @return array{value: string, time: string, free: int, seats: int} */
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
