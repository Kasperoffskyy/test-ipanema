<script setup>
/** Публичная ссылка на календарь: скопировать, поделиться (на телефоне), открыть. */
import { ref } from 'vue';

const props = defineProps({ url: { type: String, required: true } });
const copied = ref(false);
const canShare = typeof navigator !== 'undefined' && !!navigator.share;

/** Копирует ссылку в буфер обмена и на секунду показывает «Скопировано». */
async function copy() {
    await navigator.clipboard.writeText(props.url);
    copied.value = true;
    setTimeout(() => (copied.value = false), 1500);
}

/** Открывает системное окно «Поделиться». */
function share() {
    navigator.share({ url: props.url }).catch(() => {});
}
</script>

<template>
    <div class="copy-link">
        <input class="input" :value="url.replace(/^https?:\/\//, '')" readonly @focus="$event.target.select()">
        <button type="button" class="btn-icon" :title="copied ? 'Скопировано' : 'Скопировать'" @click="copy">
            <svg v-if="!copied" viewBox="0 0 24 24" class="icon"><rect x="9" y="9" width="13" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2"/></svg>
            <svg v-else viewBox="0 0 24 24" class="icon ok"><path d="m5 12 5 5 9-10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <button v-if="canShare" type="button" class="btn-icon share" title="Поделиться" @click="share">
            <svg viewBox="0 0 24 24" class="icon"><circle cx="18" cy="5" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="18" cy="19" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4" stroke="currentColor" stroke-width="2"/></svg>
        </button>
    </div>
    <a :href="url" target="_blank" rel="noopener" class="link open">
        <svg viewBox="0 0 24 24" class="icon"><path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Открыть ссылку
    </a>
</template>

<style scoped>
.copy-link { display: flex; align-items: center; gap: 4px; }
.copy-link .input { height: 40px; font-size: 14px; }
.share { color: var(--color-primary); }
.open { margin-top: 10px; }
</style>
