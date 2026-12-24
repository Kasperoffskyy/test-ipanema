<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;

/** Запись по публичной ссылке: гость подтверждает телефон, вошедший — просто выбирает время. */
class BookingRequest extends PhoneCodeRequest
{
    protected function needsPhoneCode(): bool
    {
        return $this->user() === null;
    }

    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date_format:Y-m-d H:i'],
            ...$this->phoneRules(),
            ...($this->needsPhoneCode() ? ClientRules::name() : []),
        ];
    }

    public function messages(): array
    {
        return ['starts_at.required' => 'Выберите время.'];
    }

    public function startsAt(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d H:i', $this->input('starts_at'))->startOfMinute();
    }
}
