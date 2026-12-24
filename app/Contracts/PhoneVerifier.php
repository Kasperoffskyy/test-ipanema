<?php

namespace App\Contracts;

/** Проверка кода подтверждения телефона (тестовый код, SMS-шлюз и т. п.). */
interface PhoneVerifier
{
    public function verify(string $phone, string $code): bool;
}
