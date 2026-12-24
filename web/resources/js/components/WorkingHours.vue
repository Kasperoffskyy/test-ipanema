<script setup>
/**
 * Рабочие дни и часы: переключатель дня + время «с» и «до» с шагом в час.
 * В форму уходят days[] и hours[N][starts_at|ends_at] только у включённых дней.
 */
import { reactive } from 'vue';
import TimeSelect from './TimeSelect.vue';

const props = defineProps({
    weekdays: { type: Object, required: true }, // {1: 'Пн', …}
    days: { type: Object, default: () => ({}) }, // {1: {starts_at: '09:00', ends_at: '18:00'}} — включённые
    errors: { type: Object, default: () => ({}) }, // {1: 'Понедельник: …'}
});

const HOURS = Array.from({ length: 24 }, (_, h) => `${String(h).padStart(2, '0')}:00`);

const rows = reactive(Object.entries(props.weekdays).map(([weekday, name]) => ({
    weekday: Number(weekday),
    name,
    enabled: weekday in props.days,
    startsAt: props.days[weekday]?.starts_at ?? '10:00',
    endsAt: props.days[weekday]?.ends_at ?? '18:00',
})));

/** Копирует часы первого включённого дня на все включённые дни. */
function copyToAll() {
    const source = rows.find((row) => row.enabled);
    if (!source) return;
    rows.filter((row) => row.enabled).forEach((row) => {
        row.startsAt = source.startsAt;
        row.endsAt = source.endsAt;
    });
}
</script>

<template>
    <button type="button" class="link" @click="copyToAll">
        <svg viewBox="0 0 24 24" class="icon"><path d="M13 2 3 14h9l-1 8 10-12h-9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
        Скопировать часы на все дни
    </button>

    <div class="days">
        <div v-for="row in rows" :key="row.weekday" class="day">
            <span class="day-name">{{ row.name }}</span>
            <label class="switch">
                <input type="checkbox" name="days[]" :value="row.weekday" v-model="row.enabled" :aria-label="row.name">
                <span></span>
            </label>
            <template v-if="row.enabled">
                <TimeSelect v-model="row.startsAt" :name="`hours[${row.weekday}][starts_at]`" :options="HOURS" />
                <span class="muted">–</span>
                <TimeSelect v-model="row.endsAt" :name="`hours[${row.weekday}][ends_at]`" :options="HOURS" />
            </template>
            <span v-else class="muted small">выходной</span>
            <span v-if="errors[row.weekday]" class="field-error day-error">{{ errors[row.weekday] }}</span>
        </div>
    </div>
</template>

<style scoped>
.days { margin-top: var(--space-md); }
.day { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; min-height: 48px; }
.day .muted { width: 6px; text-align: center; }
.day-name { width: 24px; font-weight: 600; font-size: 14px; }
.day-error { flex-basis: 100%; margin: 0 0 6px 38px; }
</style>
