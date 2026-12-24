<script setup>
/**
 * Свой выпадающий список времени (без нативного select). Значение уходит в форму скрытым полем.
 */
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    disabled: { type: Boolean, default: false },
    options: { type: Array, required: true }, // ['09:00', '10:00', …]
});
const model = defineModel({ type: String });
const open = ref(false);
const root = ref(null);

/**
 * Выбирает время и закрывает список.
 * @param {string} value время «ЧЧ:ММ»
 */
function pick(value) {
    model.value = value;
    open.value = false;
}

/**
 * Закрывает список по клику вне компонента.
 * @param {MouseEvent} event клик
 */
function outside(event) {
    if (root.value && !root.value.contains(event.target)) open.value = false;
}

onMounted(() => document.addEventListener('click', outside));
onBeforeUnmount(() => document.removeEventListener('click', outside));
</script>

<template>
    <div ref="root" class="time-select" :class="{ disabled, open }">
        <input type="hidden" :name="name" :value="model" :disabled="disabled">
        <button type="button" class="time-select-button" :disabled="disabled" @click="open = !open">
            {{ model }}
            <svg viewBox="0 0 24 24" class="chevron"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <ul v-if="open" class="time-select-list" role="listbox">
            <li v-for="option in options" :key="option" role="option" :aria-selected="option === model"
                :class="{ selected: option === model }" @click="pick(option)">{{ option }}</li>
        </ul>
    </div>
</template>

<style scoped>
.time-select { position: relative; width: 82px; }
.time-select-button {
    width: 100%; height: 38px; padding: 0 10px; display: flex; align-items: center; justify-content: space-between;
    border: 1px solid var(--color-border); border-radius: 10px; background: var(--color-surface); cursor: pointer; font-size: 14px;
}
.open .time-select-button { border-color: var(--color-primary); }
.disabled .time-select-button { color: var(--color-muted); background: var(--color-background); cursor: not-allowed; }
.chevron { width: 16px; height: 16px; color: var(--color-muted); }
.time-select-list {
    position: absolute; z-index: 30; top: calc(100% + 4px); left: 0; right: 0; max-height: 220px; overflow-y: auto;
    margin: 0; padding: 4px; list-style: none; background: var(--color-surface); border: 1px solid var(--color-border);
    border-radius: 12px; box-shadow: var(--shadow-card);
}
.time-select-list li { padding: 7px 10px; border-radius: 8px; cursor: pointer; font-size: 14px; }
.time-select-list li:hover { background: var(--color-background); }
.time-select-list li.selected { background: var(--color-primary-light); color: var(--color-primary); font-weight: 600; }
</style>
