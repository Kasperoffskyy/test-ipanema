<script setup>
/** Публичная ссылка на календарь с кнопкой «Скопировать». */
import { ref } from 'vue';

const props = defineProps({ url: { type: String, required: true } });
const copied = ref(false);

/** Копирует ссылку в буфер обмена и на секунду показывает «Скопировано». */
async function copy() {
    await navigator.clipboard.writeText(props.url);
    copied.value = true;
    setTimeout(() => (copied.value = false), 1500);
}
</script>

<template>
    <div role="group">
        <input :value="url" readonly @focus="$event.target.select()">
        <button type="button" @click="copy">{{ copied ? 'Скопировано' : 'Скопировать' }}</button>
    </div>
</template>
