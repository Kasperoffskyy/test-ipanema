import { createApp } from 'vue';
import SlotPicker from './components/SlotPicker.vue';
import WorkingHours from './components/WorkingHours.vue';
import BookingFormat from './components/BookingFormat.vue';
import CopyLink from './components/CopyLink.vue';
import PhoneCode from './components/PhoneCode.vue';
import CancelBooking from './components/CancelBooking.vue';

/**
 * Vue «островками» внутри Blade: сервер рендерит страницу, а элементы
 * <div data-vue="Имя" data-props="{…}"> оживают как отдельные Vue-приложения.
 * Остальной DOM Vue не компилирует — пользовательский текст не станет шаблоном.
 */
const components = { SlotPicker, WorkingHours, BookingFormat, CopyLink, PhoneCode, CancelBooking };

document.querySelectorAll('[data-vue]').forEach((el) => {
    const component = components[el.dataset.vue];
    if (component) {
        createApp(component, JSON.parse(el.dataset.props || '{}')).mount(el);
    }
});

// Всплывающие сообщения: закрытие крестиком и автоматически через 6 секунд.
document.querySelectorAll('[data-toasts] .toast').forEach((toast) => {
    toast.querySelector('[data-close]')?.addEventListener('click', () => toast.remove());
    setTimeout(() => toast.remove(), 6000);
});
