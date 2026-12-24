<?php

namespace App\Http\Requests;

use App\Contracts\PhoneVerifier;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** Общая база для форм с телефоном и кодом подтверждения (вход, регистрация, запись гостя). */
abstract class PhoneCodeRequest extends FormRequest
{
    /**
     * Нужно ли подтверждать телефон кодом в этой форме.
     *
     * @return bool
     */
    protected function needsPhoneCode(): bool
    {
        return true;
    }

    /**
     * Приводит телефон к цифрам до валидации: «+7 (700) 123-45-67» → 77001234567.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('phone')) {
            $this->merge(['phone' => User::normalizePhone($this->input('phone'))]);
        }
    }

    /**
     * Правила для телефона и кода (пусто, если код не нужен).
     *
     * @return array
     */
    protected function phoneRules(): array
    {
        if (! $this->needsPhoneCode()) {
            return [];
        }

        return [
            'phone' => ['required', 'regex:/^\d{10,15}$/'],
            'code' => ['required', 'string', 'max:10'],
        ];
    }

    /**
     * Проверка кода через PhoneVerifier после основных правил.
     *
     * @param  PhoneVerifier  $verifier  проверка кода
     * @return array
     */
    public function after(PhoneVerifier $verifier): array
    {
        return [
            function (Validator $validator) use ($verifier) {
                if (! $this->needsPhoneCode() || $validator->errors()->isNotEmpty()) {
                    return;
                }

                if (! $verifier->verify($this->string('phone')->value(), $this->string('code')->value())) {
                    $validator->errors()->add('code', 'Неверный код подтверждения.');
                }
            },
        ];
    }
}
