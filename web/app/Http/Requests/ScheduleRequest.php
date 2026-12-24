<?php

namespace App\Http\Requests;

use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\WorkingDay;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Настройка расписания: формат, вместимость и часы по отмеченным дням. */
class ScheduleRequest extends FormRequest
{
    /**
     * Правила валидации.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'format' => ['required', Rule::enum(BookingFormat::class)],
            'capacity' => ['exclude_unless:format,group', 'required', 'integer', 'min:2', 'max:500'],
            'days' => ['required', 'array', 'min:1'],
            'days.*' => ['integer', 'between:1,7'],
            'hours' => ['array'],
            'hours.*.starts_at' => ['nullable', 'date_format:H:i'],
            'hours.*.ends_at' => ['nullable', 'date_format:H:i'],
        ];
    }

    /**
     * Сообщения об ошибках.
     *
     * @return array
     */
    public function messages(): array
    {
        return ['days.required' => 'Отметьте хотя бы один рабочий день.'];
    }

    /**
     * Для каждого отмеченного дня часы должны вмещать хотя бы один 60-минутный слот.
     *
     * @return array
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach ($this->workingDays() as $weekday => $hours) {
                    $from = $hours['starts_at'] ? CarbonImmutable::parse($hours['starts_at']) : null;
                    $to = $hours['ends_at'] ? CarbonImmutable::parse($hours['ends_at']) : null;

                    if (! $from || ! $to || $from->diffInMinutes($to, false) < Schedule::SLOT_MINUTES) {
                        $validator->errors()->add(
                            "hours.$weekday",
                            WorkingDay::WEEKDAYS[$weekday].': рабочее время должно быть не меньше часа.',
                        );
                    }
                }
            },
        ];
    }

    /**
     * Выбранный формат записи.
     *
     * @return BookingFormat
     */
    public function bookingFormat(): BookingFormat
    {
        return $this->enum('format', BookingFormat::class);
    }

    /**
     * Число мест (для группового формата).
     *
     * @return int
     */
    public function capacity(): int
    {
        return $this->integer('capacity', 1);
    }

    /**
     * Часы только по отмеченным рабочим дням, ключ — день недели ISO.
     *
     * @return array<int, array{starts_at: ?string, ends_at: ?string}> только отмеченные дни
     */
    public function workingDays(): array
    {
        return collect($this->input('days', []))
            ->mapWithKeys(fn ($weekday) => [(int) $weekday => [
                'starts_at' => $this->input("hours.$weekday.starts_at"),
                'ends_at' => $this->input("hours.$weekday.ends_at"),
            ]])
            ->all();
    }
}
