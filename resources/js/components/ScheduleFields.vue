<script setup>
/**
 * Поля настройки расписания внутри обычной Blade-формы:
 * рабочие дни с часами и формат записи. Вместимость видна только у группового формата.
 */
import { computed, reactive, ref } from 'vue';

const props = defineProps({
    weekdays: { type: Object, required: true },   // {1: 'Понедельник', …}
    days: { type: Object, default: () => ({}) },  // {1: {starts_at: '09:00', ends_at: '18:00'}, …} — отмеченные
    formats: { type: Array, required: true },     // [{value, label}]
    format: { type: String, required: true },
    capacity: { type: Number, default: 5 },
});

const rows = reactive(Object.entries(props.weekdays).map(([weekday, name]) => ({
    weekday: Number(weekday),
    name,
    enabled: weekday in props.days,
    startsAt: props.days[weekday]?.starts_at ?? '09:00',
    endsAt: props.days[weekday]?.ends_at ?? '18:00',
})));

const selectedFormat = ref(props.format);
const isGroup = computed(() => selectedFormat.value === 'group');
</script>

<template>
    <fieldset>
        <legend><strong>Рабочие дни и часы</strong></legend>
        <div v-for="row in rows" :key="row.weekday" class="grid">
            <label>
                <input type="checkbox" name="days[]" :value="row.weekday" v-model="row.enabled">
                {{ row.name }}
            </label>
            <input type="time" step="3600" :name="`hours[${row.weekday}][starts_at]`" v-model="row.startsAt" :disabled="!row.enabled">
            <input type="time" step="3600" :name="`hours[${row.weekday}][ends_at]`" v-model="row.endsAt" :disabled="!row.enabled">
        </div>
    </fieldset>

    <fieldset>
        <legend><strong>Формат записи</strong> <small class="muted">(запись длится 60 минут)</small></legend>
        <label v-for="item in formats" :key="item.value">
            <input type="radio" name="format" :value="item.value" v-model="selectedFormat">
            {{ item.label }}
        </label>
        <label v-if="isGroup">Максимум участников
            <input type="number" name="capacity" min="2" max="500" :value="capacity">
        </label>
    </fieldset>
</template>
