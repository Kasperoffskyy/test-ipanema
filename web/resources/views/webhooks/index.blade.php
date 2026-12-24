<x-layouts.app title="Webhook">
    <div class="card" style="max-width: 720px; margin: 0 auto">
        <div class="row" style="margin-bottom: var(--space-lg)">
            <h1 style="margin: 0">Webhook</h1>
            <span class="spacer"></span>
            @if ($url)
                <span class="badge badge-success"><x-icon name="check-circle" /> Активен</span>
            @else
                <span class="badge">Выключен</span>
            @endif
        </div>

        <label class="field">
            <span class="field-label">URL для вебхука</span>
            <input class="input" value="{{ $url ?: 'не задан (BOOKING_WEBHOOK_URL)' }}" readonly>
        </label>
        <label class="field">
            <span class="field-label">Секрет (подпись)</span>
            <input class="input" type="password" value="••••••••••••" readonly>
            <span class="hint">HMAC-SHA256 тела запроса в заголовке X-Signature. Секрет — в .env (BOOKING_WEBHOOK_SECRET).</span>
        </label>

        <h2 class="section-title">Журнал отправок</h2>
        <p class="small muted">Последние 50 запросов, принятых имитацией внешней системы (<code>POST /webhook-sink</code>). Имена и телефоны клиентов на этой странице скрыты.</p>
        @forelse ($calls as $call)
            <details class="log-row">
                <summary>
                    @if ($call->signature_valid)
                        <x-icon name="check-circle" class="icon ok" />
                    @else
                        <x-icon name="x-circle" class="icon fail" />
                    @endif
                    <span>
                        <strong>{{ $call->event }}</strong><br>
                        <span class="small muted">{{ $call->created_at->translatedFormat('j M, H:i:s') }}</span>
                    </span>
                    <span class="spacer"></span>
                    <span @class(['badge', 'badge-success' => $call->signature_valid, 'badge-error' => ! $call->signature_valid])>{{ $call->status() }}</span>
                </summary>
                <pre>{{ json_encode($call->maskedPayload(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
            </details>
        @empty
            <div class="empty">
                <x-icon name="webhook" />
                <div>Пока пусто — создайте запись.</div>
            </div>
        @endforelse
    </div>
</x-layouts.app>
