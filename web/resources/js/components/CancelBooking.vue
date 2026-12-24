<script setup>
/**
 * Кнопка «Отменить» с подтверждением в окне. Подтверждение отправляет DELETE-форму.
 */
import { ref } from 'vue';

defineProps({
    action: { type: String, required: true },
    csrf: { type: String, required: true },
    when: { type: String, required: true }, // «пт, 25 дек, 12:00»
});

const asking = ref(false);
</script>

<template>
    <button type="button" class="btn btn-secondary btn-sm" @click="asking = true">Отменить</button>

    <Teleport to="body">
        <div v-if="asking" class="modal-backdrop" @click.self="asking = false">
            <form class="modal" method="post" :action="action">
                <input type="hidden" name="_token" :value="csrf">
                <input type="hidden" name="_method" value="delete">
                <h2>Отменить запись?</h2>
                <p class="muted">Запись на {{ when }} будет отменена, место освободится для других.</p>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" @click="asking = false">Не отменять</button>
                    <button type="submit" class="btn btn-primary">Отменить запись</button>
                </div>
            </form>
        </div>
    </Teleport>
</template>

<style scoped>
.modal-backdrop { position: fixed; inset: 0; z-index: 60; background: rgb(41 41 48 / 40%); display: flex; align-items: flex-end; justify-content: center; padding: var(--space-md); }
@media (min-width: 721px) { .modal-backdrop { align-items: center; } }
.modal { width: min(420px, 100%); background: var(--color-surface); border-radius: var(--radius-card); padding: var(--space-lg); }
.modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-sm); }
</style>
