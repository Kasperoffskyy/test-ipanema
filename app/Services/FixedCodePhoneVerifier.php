<?php

namespace App\Services;

use App\Contracts\PhoneVerifier;

/** Прототип: любой номер подтверждается одним тестовым кодом (по умолчанию 0000). */
final class FixedCodePhoneVerifier implements PhoneVerifier
{
    /**
     * Проверяет код подтверждения для номера телефона.
     *
     * @param  string  $phone  телефон (цифры)
     * @param  string  $code  код подтверждения
     * @return bool
     */
    public function verify(string $phone, string $code): bool
    {
        return hash_equals((string) config('booking.otp_code'), $code);
    }
}
