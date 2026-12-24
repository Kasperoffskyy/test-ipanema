import { createApp } from 'vue';
import SlotPicker from './components/SlotPicker.vue';
import WorkingHours from './components/WorkingHours.vue';
import BookingFormat from './components/BookingFormat.vue';
import CopyLink from './components/CopyLink.vue';
import PhoneCode from './components/PhoneCode.vue';
import CancelBooking from './components/CancelBooking.vue';
import AuthModal from './components/AuthModal.vue';

/**
 * Vue «островками» внутри Blade: сервер рендерит страницу, а элементы
 * <div data-vue="Имя" data-props="{…}"> оживают как отдельные Vue-приложения.
 * Остальной DOM Vue не компилирует — пользовательский текст не станет шаблоном.
 */
const components = { SlotPicker, WorkingHours, BookingFormat, CopyLink, PhoneCode, CancelBooking, AuthModal };

document.querySelectorAll('[data-vue]').forEach((el) => {
    const component = components[el.dataset.vue];
    try {
        if (component) createApp(component, JSON.parse(el.dataset.props || '{}')).mount(el);
    } catch (error) {
        console.error(`Не удалось запустить ${el.dataset.vue}`, error); // остальные компоненты страницы работают
    }
});

// Всплывающие сообщения: закрытие крестиком и автоматически через 6 секунд.
document.querySelectorAll('[data-toasts] .toast').forEach((toast) => {
    toast.querySelector('[data-close]')?.addEventListener('click', () => toast.remove());
    setTimeout(() => toast.remove(), 6000);
});

// Ссылки «Войти» / «Регистрация» открывают окно вместо перехода на страницу.
document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-auth]');
    if (!link || !document.querySelector('[data-vue="AuthModal"]')) return;
    event.preventDefault();
    link.closest('details')?.removeAttribute('open');
    window.dispatchEvent(new CustomEvent('auth:open', { detail: link.dataset.auth }));
});
