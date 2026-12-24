<script setup>
/**
 * Окно «Вход / Регистрация». Открывается событием auth:open (ссылки с data-auth) или сразу —
 * если сервер вернул ошибки валидации этой формы. Формы отправляются обычным POST.
 */
import { onBeforeUnmount, onMounted, ref } from 'vue';
import PhoneCode from './PhoneCode.vue';

const props = defineProps({
    open: { type: String, default: '' }, // '' | 'login' | 'register'
    csrf: { type: String, required: true },
    urls: { type: Object, required: true }, // {login, register}
    back: { type: String, default: '' }, // куда вернуться после входа
    old: { type: Object, default: () => ({}) },
    errors: { type: Object, default: () => ({}) },
});

const tab = ref(props.open);
// Ошибки и введённые значения относятся только к той форме, которую отправляли.
const sentTab = props.open;

/**
 * Ошибка поля, если она пришла от отправленной формы.
 * @param {string} field имя поля
 * @returns {string}
 */
const error = (field) => (tab.value === sentTab ? props.errors[field] ?? '' : '');

/**
 * Сохранённое значение поля отправленной формы.
 * @param {string} field имя поля
 * @returns {string}
 */
const old = (field) => (tab.value === sentTab ? props.old[field] ?? '' : '');

/**
 * Открывает окно на нужной вкладке.
 * @param {CustomEvent} event событие с detail = 'login' | 'register'
 */
function onOpen(event) {
    tab.value = event.detail || 'login';
}

/**
 * Закрывает окно по Escape.
 * @param {KeyboardEvent} event событие клавиатуры
 */
function onKey(event) {
    if (event.key === 'Escape') tab.value = '';
}

onMounted(() => {
    window.addEventListener('auth:open', onOpen);
    window.addEventListener('keydown', onKey);
});
onBeforeUnmount(() => {
    window.removeEventListener('auth:open', onOpen);
    window.removeEventListener('keydown', onKey);
});
</script>

<template>
    <Teleport to="body">
        <div v-if="tab" class="auth-backdrop" @click.self="tab = ''">
            <div class="auth-modal" role="dialog" aria-modal="true">
                <button type="button" class="btn-icon auth-close" aria-label="Закрыть" @click="tab = ''">
                    <svg viewBox="0 0 24 24" class="icon"><path d="M18 6 6 18M6 6l12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>

                <div class="segmented">
                    <input id="auth-login" type="radio" value="login" v-model="tab"><label for="auth-login">Вход</label>
                    <input id="auth-register" type="radio" value="register" v-model="tab"><label for="auth-register">Регистрация</label>
                </div>

                <form v-if="tab === 'login'" key="login" method="post" :action="urls.login">
                    <input type="hidden" name="_token" :value="csrf">
                    <input type="hidden" name="_auth" value="login">
                    <input type="hidden" name="back" :value="back">
                    <p class="muted small">Войдите по номеру телефона — администратор или клиент.</p>
                    <PhoneCode :phone="old('phone')" :phone-error="error('phone')" :code-error="error('code')"
                               :code-sent="!!old('phone')" submit-label="Войти" />
                </form>

                <form v-else key="register" method="post" :action="urls.register">
                    <input type="hidden" name="_token" :value="csrf">
                    <input type="hidden" name="_auth" value="register">
                    <p class="muted small">Регистрация администратора: после неё настроите расписание и получите ссылку.</p>
                    <label class="field">
                        <span class="field-label">Имя <span class="req">*</span></span>
                        <input class="input" :class="{ invalid: error('first_name') }" name="first_name" :value="old('first_name')" required maxlength="100" autocomplete="given-name">
                        <span v-if="error('first_name')" class="field-error">{{ error('first_name') }}</span>
                    </label>
                    <label class="field">
                        <span class="field-label">Фамилия <span class="req">*</span></span>
                        <input class="input" :class="{ invalid: error('last_name') }" name="last_name" :value="old('last_name')" required maxlength="100" autocomplete="family-name">
                        <span v-if="error('last_name')" class="field-error">{{ error('last_name') }}</span>
                    </label>
                    <label class="field">
                        <span class="field-label">Название бизнеса</span>
                        <input class="input" name="business_name" :value="old('business_name')" maxlength="255" autocomplete="organization">
                        <span class="hint">Необязательно</span>
                    </label>
                    <PhoneCode :phone="old('phone')" :phone-error="error('phone')" :code-error="error('code')"
                               :code-sent="!!old('phone')" submit-label="Зарегистрироваться" />
                </form>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.auth-backdrop {
    position: fixed; inset: 0; z-index: 70; background: rgb(41 41 48 / 45%);
    display: flex; align-items: center; justify-content: center; padding: var(--space-md);
}
.auth-modal {
    position: relative; width: min(440px, 100%); max-height: calc(100dvh - 32px); overflow-y: auto;
    background: var(--color-surface); border-radius: var(--radius-card); padding: var(--space-xl) var(--space-lg) var(--space-lg);
    box-shadow: 0 24px 64px rgb(41 41 48 / 25%);
}
.auth-close { position: absolute; top: 8px; right: 8px; }
.segmented { margin-top: var(--space-sm); }
@media (max-width: 720px) {
    .auth-backdrop { align-items: flex-end; padding: 0; }
    .auth-modal { width: 100%; border-radius: var(--radius-card) var(--radius-card) 0 0; max-height: 92dvh; padding-bottom: calc(var(--space-lg) + env(safe-area-inset-bottom)); }
}
</style>
