<?php

namespace App\Http\Resources;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Запись в формате для внешней системы (тело webhook-а).
 *
 * @mixin Booking
 */
class BookingResource extends JsonResource
{
    /**
     * Данные записи для внешней системы.
     *
     * @param  Request  $request  HTTP-запрос
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'starts_at' => $this->starts_at->toIso8601String(),
            'duration_minutes' => Schedule::SLOT_MINUTES,
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'client' => [
                'id' => $this->client->id,
                'name' => $this->client->full_name,
                'phone' => $this->client->phone,
            ],
            'schedule' => [
                'slug' => $this->schedule->slug,
                'format' => $this->schedule->format->value,
                'business' => $this->schedule->owner->display_name,
            ],
        ];
    }
}
