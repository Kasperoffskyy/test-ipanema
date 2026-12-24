<?php

namespace App\Http\Requests;

/** Переиспользуемые правила для имени и фамилии. */
final class ClientRules
{
    /**
     * Правила для имени и фамилии.
     *
     * @return array
     */
    public static function name(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
        ];
    }
}
