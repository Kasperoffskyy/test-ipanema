<?php

namespace App\Contracts;

/** Проверка кода подтверждения телефона (тестовый код, SMS-шлюз и т. п.). */
interface PhoneVerifier
{
    /**
     * Верен ли код подтверждения для номера.
     *
     * @param  string  $phone  телефон (цифры)
     * @param  string  $code  код подтверждения
     * @return bool
     */
    public function verify(string $phone, string $code): bool;
}
