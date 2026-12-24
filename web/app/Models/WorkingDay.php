<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Рабочий день недели расписания с часами начала и окончания. */
#[Fillable(['weekday', 'starts_at', 'ends_at'])]
class WorkingDay extends Model
{
    public const WEEKDAYS = [
        1 => 'Понедельник', 2 => 'Вторник', 3 => 'Среда', 4 => 'Четверг',
        5 => 'Пятница', 6 => 'Суббота', 7 => 'Воскресенье',
    ];

    /** Короткие названия дней недели для интерфейса. */
    public const WEEKDAYS_SHORT = [1 => 'Пн', 2 => 'Вт', 3 => 'Ср', 4 => 'Чт', 5 => 'Пт', 6 => 'Сб', 7 => 'Вс'];

    /**
     * Приведение типов атрибутов.
     *
     * @return array
     */
    protected function casts(): array
    {
        return ['weekday' => 'integer'];
    }

    /**
     * Расписание, к которому относится день.
     *
     * @return BelongsTo
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
