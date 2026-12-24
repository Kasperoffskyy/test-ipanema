{{-- Поле формы с подписью, подсказкой и ошибкой: <x-input name="first_name" label="Имя" required /> --}}
@props(['name', 'label', 'required' => false, 'hint' => null, 'value' => null])
<label class="field">
    <span class="field-label">{{ $label }} @if ($required)<span class="req">*</span>@endif</span>
    <input name="{{ $name }}" value="{{ old($name, $value) }}" @required($required)
        {{ $attributes->class(['input', 'invalid' => $errors->has($name)]) }}>
    @if ($hint)<span class="hint">{{ $hint }}</span>@endif
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</label>
