{{-- Точка монтирования Vue-компонента: <x-vue name="SlotPicker" :props="[...]" /> --}}
@props(['name', 'props' => []])
<div data-vue="{{ $name }}" data-props="{{ json_encode($props, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) }}"></div>
