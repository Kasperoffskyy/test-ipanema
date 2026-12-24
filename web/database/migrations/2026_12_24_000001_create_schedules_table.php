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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); // одно расписание на администратора
            $table->string('slug', 32)->unique(); // публичная ссылка /c/{slug}
            $table->string('format', 16);
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->timestamps();
        });

        Schema::create('working_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday'); // ISO: 1 = понедельник … 7 = воскресенье
            $table->time('starts_at');
            $table->time('ends_at');
            $table->timestamps();

            $table->unique(['schedule_id', 'weekday']);
        });
    }

    /**
     * Удаляет таблицы.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('working_days');
        Schema::dropIfExists('schedules');
    }
};
