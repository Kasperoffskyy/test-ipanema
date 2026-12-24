<script setup>
/**
 * Выбор даты и времени записи. Выбранный слот уходит в Blade-форму скрытым полем starts_at.
 */
import { computed, ref } from 'vue';

const props = defineProps({
    // [{date: '2026-12-25', label: 'пт, 25 дек', slots: [{value: '2026-12-25 10:00', time: '10:00', free: 3, seats: 5}]}]
    days: { type: Array, required: true },
    selected: { type: String, default: '' },
});

const value = ref(props.selected);
const activeDate = ref(props.selected.slice(0, 10) || props.days[0]?.date);
const activeDay = computed(() => props.days.find((day) => day.date === activeDate.value));
const freeIn = (day) => day.slots.reduce((sum, slot) => sum + slot.free, 0);
</script>

<template>
    <input type="hidden" name="starts_at" :value="value">

    <div class="picker-days">
        <button v-for="day in days" :key="day.date" type="button"
                :class="{ outline: day.date !== activeDate, secondary: !freeIn(day) }"
                @click="activeDate = day.date">
            {{ day.label }}
        </button>
    </div>

    <div v-if="activeDay" class="picker-slots">
        <button v-for="slot in activeDay.slots" :key="slot.value" type="button"
                :disabled="!slot.free" :class="{ outline: slot.value !== value }"
                @click="value = slot.value">
            {{ slot.time }}
            <small v-if="slot.seats > 1">{{ slot.free }} мест</small>
            <small v-else-if="!slot.free">занято</small>
        </button>
    </div>
    <p v-if="!value" class="muted">Выберите время.</p>
</template>

<style scoped>
.picker-days, .picker-slots { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1rem; }
.picker-days button, .picker-slots button { width: auto; margin: 0; padding: .35rem .8rem; }
small { opacity: .8; margin-left: .3rem; }
</style>
