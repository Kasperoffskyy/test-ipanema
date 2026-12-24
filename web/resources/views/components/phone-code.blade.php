@props(['submit' => ''])
{{-- Телефон с маской + «Получить код» + 4 ячейки кода (Vue-компонент PhoneCode). --}}
<x-vue name="PhoneCode" :props="[
    'phone' => old('phone', ''),
    'phoneError' => $errors->first('phone'),
    'codeError' => $errors->first('code'),
    'codeSent' => old('phone') !== null,
    'submitLabel' => $submit,
]" />
