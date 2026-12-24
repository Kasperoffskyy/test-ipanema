<?php

namespace App\Services;

use App\Contracts\PhoneVerifier;
use Illuminate\Container\Attributes\Config;

/** Прототип: любой номер подтверждается одним тестовым кодом (по умолчанию 0000). */
final class FixedCodePhoneVerifier implements PhoneVerifier
{
    /** Код берётся из config/booking.php. */
    public function __construct(
        #[Config('booking.otp_code')] private readonly string $code,
    ) {}

    /** {@inheritDoc} */
    public function verify(string $phone, string $code): bool
    {
        return hash_equals($this->code, $code);
    }
}
