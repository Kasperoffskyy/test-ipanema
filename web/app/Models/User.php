<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** Пользователь: администратор (есть расписание) и/или клиент (есть записи). Вход по телефону. */
#[Fillable(['first_name', 'last_name', 'phone', 'business_name'])]
#[Hidden(['remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    /**
     * Расписание, если пользователь — администратор.
     *
     * @return HasOne
     */
    public function schedule(): HasOne
    {
        return $this->hasOne(Schedule::class);
    }

    /**
     * Записи пользователя как клиента (к любым администраторам).
     *
     * @return HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Оставляет в номере только цифры.
     *
     * @param  ?string  $phone  телефон (цифры)
     * @return string
     */
    public static function normalizePhone(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone);
    }

    /**
     * Телефон всегда хранится цифрами.
     *
     * @return Attribute
     */
    protected function phone(): Attribute
    {
        return Attribute::set(fn (?string $value) => self::normalizePhone($value));
    }

    /**
     * Имя и фамилия.
     *
     * @return Attribute
     */
    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->first_name} {$this->last_name}"));
    }

    /**
     * Название для публичной страницы: бизнес или имя.
     *
     * @return Attribute
     */
    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => $this->business_name ?: $this->full_name);
    }
}
