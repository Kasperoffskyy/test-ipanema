<?php

namespace App\Models;

use App\Enums\BookingFormat;
use Database\Factories\ScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Расписание администратора: формат записи, вместимость и публичная ссылка (slug). */
#[Fillable(['format', 'capacity'])]
class Schedule extends Model
{
    /** @use HasFactory<ScheduleFactory> */
    use HasFactory;

    public const SLOT_MINUTES = 60;

    /**
     * При создании выдаёт случайный slug для публичной ссылки.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function (Schedule $schedule) {
            $schedule->slug ??= Str::lower(Str::random(10));
        });
    }

    /**
     * Приведение типов атрибутов.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'format' => BookingFormat::class,
            'capacity' => 'integer',
        ];
    }

    /**
     * Администратор — владелец расписания.
     *
     * @return BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Рабочие дни недели с часами.
     *
     * @return HasMany
     */
    public function workingDays(): HasMany
    {
        return $this->hasMany(WorkingDay::class)->orderBy('weekday');
    }

    /**
     * Все записи к администратору.
     *
     * @return HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Сколько клиентов помещается в один слот: у индивидуального формата всегда один.
     *
     * @return int
     */
    public function seats(): int
    {
        return $this->format === BookingFormat::Group ? $this->capacity : 1;
    }
}
