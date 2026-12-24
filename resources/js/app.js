import { createApp } from 'vue';
import SlotPicker from './components/SlotPicker.vue';
import ScheduleFields from './components/ScheduleFields.vue';
import CopyLink from './components/CopyLink.vue';

/**
 * Vue «островками» внутри Blade: сервер рендерит страницу, а элементы
 * <div data-vue="Имя" data-props="{…}"> оживают как отдельные Vue-приложения.
 * Остальной DOM Vue не компилирует — пользовательский текст не станет шаблоном.
 */
const components = { SlotPicker, ScheduleFields, CopyLink };

document.querySelectorAll('[data-vue]').forEach((el) => {
    const component = components[el.dataset.vue];
    if (component) {
        createApp(component, JSON.parse(el.dataset.props || '{}')).mount(el);
    }
});
