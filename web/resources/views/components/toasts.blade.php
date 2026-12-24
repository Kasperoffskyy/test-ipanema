{{-- Всплывающие сообщения: успех (flash status) и ошибки, у которых нет своего поля на странице. Закрываются крестиком или сами через 6 с. --}}
@php($general = collect(['starts_at', 'booking'])->flatMap(fn ($key) => $errors->get($key)))
@if (session('status') || $general->isNotEmpty())
    <div class="toasts" data-toasts>
        @if (session('status'))
            <div class="toast toast-success" role="status">
                <x-icon name="check-circle" /> <span>{{ session('status') }}</span>
                <button type="button" aria-label="Закрыть" data-close><x-icon name="x" /></button>
            </div>
        @endif
        @foreach ($general as $error)
            <div class="toast toast-error" role="alert">
                <x-icon name="x-circle" /> <span>{{ $error }}</span>
                <button type="button" aria-label="Закрыть" data-close><x-icon name="x" /></button>
            </div>
        @endforeach
    </div>
@endif
