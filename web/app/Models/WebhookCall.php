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
}
