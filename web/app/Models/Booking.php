<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Запись клиента на слот расписания. Отменённая запись остаётся в истории и не занимает место. */
#[Fillable(['user_id', 'starts_at', 'cancelled_at'])]
class Booking extends Model
{
    /**
     * Приведение типов атрибутов.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    /**
     * Расписание (администратор), к которому запись.
     *
     * @return BelongsTo
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Клиент, который записался.
     *
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Не отменённые записи — только они занимают место.
     *
     * @param  Builder  $query  построитель запроса
     * @return void
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereNull('cancelled_at');
    }

    /**
     * Записи, которые ещё не начались.
     *
     * @param  Builder  $query  построитель запроса
     * @return void
     */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now());
    }

    /**
     * Можно ли отменить: не отменена и ещё не началась.
     *
     * @return bool
     */
    public function isCancellable(): bool
    {
        return $this->cancelled_at === null && $this->starts_at->isFuture();
    }
}
