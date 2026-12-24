<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Миграция схемы. */
return new class extends Migration
{
    /**
     * Создаёт таблицы.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            // Подсчёт занятых мест в слоте и список записей администратора.
            $table->index(['schedule_id', 'starts_at', 'cancelled_at']);
            // Личный кабинет клиента (foreign key на user_id покрывается этим индексом).
            $table->index(['user_id', 'starts_at']);
        });

        // Локальная имитация внешней системы: сюда приходят webhook-и.
        Schema::create('webhook_calls', function (Blueprint $table) {
            $table->id();
            $table->string('event', 50);
            $table->json('payload');
            $table->boolean('signature_valid');
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Удаляет таблицы.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_calls');
        Schema::dropIfExists('bookings');
    }
};
