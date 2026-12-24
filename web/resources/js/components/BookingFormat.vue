<script setup>
/**
 * Формат записи: две карточки (индивидуальный / групповой); у группового — степпер «Максимум участников».
 */
import { ref } from 'vue';

const props = defineProps({
    formats: { type: Array, required: true }, // [{value, label, hint}]
    format: { type: String, required: true },
    capacity: { type: Number, default: 5 },
});

const MIN = 2;
const MAX = 500;
const selected = ref(props.format);
const seats = ref(Math.max(MIN, props.capacity));

/**
 * Меняет число мест в пределах 2–500.
 * @param {number} delta на сколько изменить
 */
function step(delta) {
    seats.value = Math.min(MAX, Math.max(MIN, seats.value + delta));
}
</script>

<template>
    <label v-for="item in formats" :key="item.value" class="format" :class="{ on: selected === item.value }">
        <input type="radio" name="format" :value="item.value" v-model="selected">
        <span class="radio"></span>
        <span>
            <strong>{{ item.label }}</strong>
            <span class="muted small">{{ item.hint }}</span>
            <span v-if="item.value === 'group' && selected === 'group'" class="capacity" @click.prevent>
                <span class="small">Максимум участников</span>
                <span class="stepper">
                    <button type="button" @click="step(-1)" :disabled="seats <= MIN" aria-label="Меньше">−</button>
                    <input name="capacity" type="number" :min="MIN" :max="MAX" v-model.number="seats" @click.stop>
                    <button type="button" @click="step(1)" :disabled="seats >= MAX" aria-label="Больше">+</button>
                </span>
            </span>
        </span>
    </label>
</template>

<style scoped>
.format {
    display: flex; gap: 12px; padding: 14px; border: 1px solid var(--color-border); border-radius: 14px; cursor: pointer;
    margin-bottom: var(--space-sm); transition: border-color .15s, background .15s;
}
.format.on { border-color: var(--color-primary); background: var(--color-primary-light); }
.format > span:last-child { display: flex; flex-direction: column; gap: 2px; flex: 1; }
.format input[type=radio] { display: none; }
.radio { width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--color-border); flex: none; margin-top: 1px; background: #fff; }
.on .radio { border: 6px solid var(--color-primary); }
.capacity { display: flex; flex-direction: column; gap: 6px; margin-top: 10px; cursor: default; }
.stepper { display: inline-flex; align-items: center; border: 1px solid var(--color-border); border-radius: 10px; background: #fff; width: max-content; }
.stepper button { width: 40px; height: 38px; border: 0; background: none; font-size: 18px; cursor: pointer; color: var(--color-text); }
.stepper button:disabled { color: var(--color-border); cursor: not-allowed; }
.stepper input { width: 52px; height: 38px; border: 0; text-align: center; font-weight: 600; outline: none; -moz-appearance: textfield; }
.stepper input::-webkit-outer-spin-button, .stepper input::-webkit-inner-spin-button { -webkit-appearance: none; }
</style>
