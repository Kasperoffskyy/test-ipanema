<?php

namespace App\Http\Requests;

use App\Contracts\PhoneVerifier;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** Общая база для форм с телефоном и кодом подтверждения (вход, регистрация, запись гостя). */
abstract class PhoneCodeRequest extends FormRequest
{
    /** Нужно ли подтверждать телефон кодом в этой форме. */
    protected function needsPhoneCode(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('phone')) {
            $this->merge(['phone' => User::normalizePhone($this->input('phone'))]);
        }
    }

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
