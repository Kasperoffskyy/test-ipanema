<x-layouts.app title="Webhook-и">
    <h1>Внешняя система (имитация)</h1>
    <p class="muted">Последние 50 webhook-ов, принятых на <code>POST /webhook-sink</code>. Отправка идёт в фоне через очередь Redis.</p>
    @forelse ($calls as $call)
        <details>
            <summary>
                {{ $call->created_at->format('d.m H:i:s') }} · <strong>{{ $call->event }}</strong>
                · подпись {{ $call->signature_valid ? 'верна' : 'НЕ верна' }}
            </summary>
            <pre>{{ json_encode($call->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </details>
    @empty
        <p>Пока пусто — создайте запись.</p>
    @endforelse
</x-layouts.app>
