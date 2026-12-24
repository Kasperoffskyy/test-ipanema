<script setup>
/**
 * Телефон с маской «+7 (701) 123-45-67», кнопка «Получить код» и код из 4 ячеек.
 * В форму уходят поля phone (как ввели) и code (4 цифры); номер к цифрам приводит сервер.
 */
import { computed, nextTick, ref } from 'vue';

const props = defineProps({
    phone: { type: String, default: '' },
    phoneError: { type: String, default: '' },
    codeError: { type: String, default: '' },
    codeSent: { type: Boolean, default: false },
    submitLabel: { type: String, default: '' }, // пусто — кнопку отправки рисует сама страница
});

const LENGTH = 4;
const phone = ref(format(props.phone));
const sent = ref(props.codeSent);
const digits = ref(Array(LENGTH).fill(''));
const cells = ref([]);
const code = computed(() => digits.value.join(''));
const phoneValid = computed(() => phone.value.replace(/\D/g, '').length >= 11);

/**
 * Форматирует номер по маске +7 (XXX) XXX-XX-XX.
 * @param {string} value введённый текст
 * @returns {string}
 */
function format(value) {
    let d = value.replace(/\D/g, '');
    if (!d) return '';
    if (d[0] === '8') d = '7' + d.slice(1);
    if (d[0] !== '7') d = '7' + d;
    d = d.slice(0, 11);
    const p = [d.slice(1, 4), d.slice(4, 7), d.slice(7, 9), d.slice(9, 11)];
    let out = '+7';
    if (p[0]) out += ` (${p[0]}`;
    if (p[0].length === 3) out += ')';
    if (p[1]) out += ` ${p[1]}`;
    if (p[2]) out += `-${p[2]}`;
    if (p[3]) out += `-${p[3]}`;
    return out;
}

/** Показывает ячейки кода и ставит курсор в первую. */
async function sendCode() {
    sent.value = true;
    await nextTick();
    cells.value[0]?.focus();
}

/**
 * Ввод цифры: переход к следующей ячейке, вставка кода целиком.
 * @param {number} index номер ячейки
 * @param {InputEvent} event событие ввода
 */
function onInput(index, event) {
    const value = event.target.value.replace(/\D/g, '');
    if (value.length > 1) {
        value.slice(0, LENGTH).split('').forEach((ch, i) => (digits.value[i] = ch));
        cells.value[Math.min(value.length, LENGTH) - 1]?.focus();
        return;
    }
    digits.value[index] = value;
    if (value && index < LENGTH - 1) cells.value[index + 1]?.focus();
}

/**
 * Backspace в пустой ячейке — назад к предыдущей.
 * @param {number} index номер ячейки
 * @param {KeyboardEvent} event событие клавиатуры
 */
function onKeydown(index, event) {
    if (event.key === 'Backspace' && !digits.value[index] && index > 0) cells.value[index - 1]?.focus();
}
</script>

<template>
    <label class="field">
        <span class="field-label">Номер телефона <span class="req">*</span></span>
        <input class="input" :class="{ invalid: phoneError }" type="tel" name="phone" autocomplete="tel"
               placeholder="+7 (701) 123-45-67" :value="phone" required
               @input="phone = format($event.target.value); $event.target.value = phone">
        <span v-if="phoneError" class="field-error">{{ phoneError }}</span>
    </label>

    <button v-if="!sent" type="button" class="btn btn-primary btn-block" :disabled="!phoneValid" @click="sendCode">
        Получить код
    </button>

    <div v-else class="field">
        <span class="field-label">Код подтверждения <span class="req">*</span></span>
        <div class="code-cells">
            <input v-for="(digit, i) in digits" :key="i" :ref="(el) => (cells[i] = el)" :value="digit"
                   inputmode="numeric" autocomplete="one-time-code" maxlength="4" aria-label="Цифра кода"
                   @input="onInput(i, $event)" @keydown="onKeydown(i, $event)">
        </div>
        <input type="hidden" name="code" :value="code">
        <span v-if="codeError" class="field-error">{{ codeError }}</span>
        <span class="hint">Тестовый режим: код всегда 0000</span>
    </div>

    <button v-if="sent && submitLabel" type="submit" class="btn btn-primary btn-block" :disabled="code.length < 4">
        {{ submitLabel }}
    </button>
</template>
