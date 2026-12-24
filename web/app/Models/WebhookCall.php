<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Запрос, принятый локальной имитацией внешней системы. */
#[Fillable(['event', 'payload', 'signature_valid'])]
class WebhookCall extends Model
{
    public const UPDATED_AT = null;

    /**
     * Приведение типов атрибутов.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'signature_valid' => 'boolean',
        ];
    }

    /**
     * HTTP-код, которым заглушка ответила на запрос.
     *
     * @return int
     */
    public function status(): int
    {
        return $this->signature_valid ? 200 : 401;
    }

    /**
     * Тело запроса для показа на публичной странице: имя и телефон клиента скрыты.
     *
     * @return array<string, mixed>
     */
    public function maskedPayload(): array
    {
        $payload = $this->payload;

        if (isset($payload['booking']['client'])) {
            $client = &$payload['booking']['client'];
            $client['name'] = mb_substr((string) ($client['name'] ?? ''), 0, 1).'***';
            $client['phone'] = '***'.substr((string) ($client['phone'] ?? ''), -2);
        }

        return $payload;
    }
}
