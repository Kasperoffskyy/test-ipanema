<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика пользователей (администраторов и клиентов).
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Состояние модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'phone' => '7'.fake()->unique()->numerify('70#######'),
            'business_name' => null,
        ];
    }
}
