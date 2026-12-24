<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;

/** Запись по публичной ссылке: гость подтверждает телефон, вошедший — просто выбирает время. */
class BookingRequest extends PhoneCodeRequest
{
    /** Код нужен только гостю: вошедший клиент уже подтверждён. */
    protected function needsPhoneCode(): bool
    {
        return $this->user() === null;
    }

    /** Правила валидации. */
    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date_format:Y-m-d H:i'],
            ...$this->phoneRules(),
            ...($this->needsPhoneCode() ? ClientRules::name() : []),
        ];
    }

    /** Сообщения об ошибках. */
    public function messages(): array
    {
        return ['starts_at.required' => 'Выберите время.'];
    }

    /** Выбранное время начала слота. */
    public function startsAt(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d H:i', $this->input('starts_at'))->startOfMinute();
    }
}
