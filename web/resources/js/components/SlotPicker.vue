<script setup>
/**
 * Выбор даты и времени записи + липкая кнопка «Записаться на …».
 * Выбранный слот уходит в форму скрытым полем starts_at.
 */
import { computed, ref } from 'vue';

const props = defineProps({
    // [{date, weekday: 'Пт', day: '25 дек', label: 'пт, 25 дек', slots: [{value, time, free, seats}]}]
    days: { type: Array, required: true },
    selected: { type: String, default: '' },
});

const value = ref(props.selected);
const firstFree = props.days.find((day) => day.slots.some((slot) => slot.free));
const activeDate = ref(props.selected.slice(0, 10) || firstFree?.date || props.days[0]?.date);
const activeDay = computed(() => props.days.find((day) => day.date === activeDate.value));
const chosen = computed(() => {
    for (const day of props.days) {
        const slot = day.slots.find((s) => s.value === value.value);
        if (slot) return `${day.label}, ${slot.time}`;
    }
    return '';
});

/**
 * Сколько свободных мест за день.
 * @param {{slots: Array}} day день
 * @returns {number}
 */
const freeIn = (day) => day.slots.reduce((sum, slot) => sum + slot.free, 0);

/**
 * «1 место», «3 места», «5 мест».
 * @param {number} n число
 * @returns {string}
 */
function seats(n) {
    const mod10 = n % 10, mod100 = n % 100;
    if (mod10 === 1 && mod100 !== 11) return `${n} место`;
    if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return `${n} места`;
    return `${n} мест`;
}
</script>

<template>
    <input type="hidden" name="starts_at" :value="value">

    <div class="days-strip">
        <button v-for="day in days" :key="day.date" type="button" class="day-chip"
                :class="{ on: day.date === activeDate, full: !freeIn(day) }" @click="activeDate = day.date">
            <span>{{ day.weekday }}</span>
            <small>{{ day.day }}</small>
        </button>
    </div>

    <h2>Выберите время</h2>
    <div v-if="activeDay" class="slots-grid">
        <button v-for="slot in activeDay.slots" :key="slot.value" type="button" class="slot"
                :class="{ on: slot.value === value }" :disabled="!slot.free" @click="value = slot.value">
            <strong>{{ slot.time }}</strong>
            <small>{{ slot.free ? (slot.seats > 1 ? seats(slot.free) : 'свободно') : 'занято' }}</small>
        </button>
    </div>

    <!-- Кнопка — в конце формы (место задаёт Blade: #booking-submit); на телефоне прилипает к низу экрана. -->
    <Teleport to="#booking-submit">
        <div class="sticky-cta">
            <button type="submit" class="btn btn-primary btn-block" :disabled="!value">
                {{ chosen ? `Записаться на ${chosen}` : 'Выберите время' }}
            </button>
        </div>
    </Teleport>
</template>

<style scoped>
.days-strip { display: flex; gap: var(--space-sm); overflow-x: auto; padding-bottom: 4px; margin-bottom: var(--space-lg); scrollbar-width: none; }
.day-chip {
    flex: none; width: 64px; padding: 10px 0; border-radius: 14px; border: 1px solid var(--color-border);
    background: var(--color-surface); cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 2px;
}
.day-chip span { font-weight: 700; font-size: 14px; }
.day-chip small { font-size: 12px; color: var(--color-muted); }
.day-chip.full { opacity: .5; }
.day-chip.on { background: var(--color-primary); border-color: var(--color-primary); color: #fff; opacity: 1; }
.day-chip.on small { color: #fff; }
.slots-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-sm); }
@media (min-width: 721px) { .slots-grid { grid-template-columns: repeat(5, 1fr); } }
.slot {
    padding: 12px 6px; border-radius: 14px; border: 1px solid var(--color-border); background: var(--color-surface);
    cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 2px;
}
.slot strong { font-size: 16px; }
.slot small { font-size: 12px; color: var(--color-muted); }
.slot:hover:not(:disabled) { border-color: var(--color-primary); }
.slot.on { background: var(--color-primary); border-color: var(--color-primary); color: #fff; }
.slot.on small { color: #fff; }
.slot:disabled { background: var(--color-background); color: var(--color-muted); cursor: not-allowed; border-color: transparent; }
.sticky-cta { margin-top: var(--space-md); }
.sticky-cta .btn { max-width: 440px; margin: 0 auto; display: flex; box-shadow: 0 8px 24px rgb(219 39 119 / 25%); }
@media (max-width: 720px) {
    .sticky-cta {
        position: fixed; left: 0; right: 0; bottom: 0; z-index: 25; margin: 0;
        padding: 12px var(--space-md) calc(12px + env(safe-area-inset-bottom));
        background: linear-gradient(to top, var(--color-background) 70%, transparent);
    }
}
</style>
