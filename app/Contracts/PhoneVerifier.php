<?php

namespace App\Contracts;

/** Проверка кода подтверждения телефона (тестовый код, SMS-шлюз и т. п.). */
interface PhoneVerifier
{
    /** Верен ли код подтверждения для номера. */
    public function verify(string $phone, string $code): bool;
}
