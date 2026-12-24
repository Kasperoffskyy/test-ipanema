<label>Номер телефона
    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+7 700 123 45 67" required>
</label>
<label>Код подтверждения
    <input type="text" name="code" inputmode="numeric" maxlength="10" placeholder="0000" required>
    <small class="muted">Тестовый режим: код всегда 0000.</small>
</label>
