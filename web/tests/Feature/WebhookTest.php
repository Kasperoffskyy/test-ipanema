<?php

namespace Tests\Feature;

use App\Contracts\BookingManager;
use App\Models\Schedule;
use App\Models\User;
use App\Models\WebhookCall;
use App\Services\HttpBookingWebhook;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Отправка информации о бронировании во внешнюю систему.
 */
class WebhookTest extends TestCase
{
    /**
     * Подготовка: адрес и секрет внешней системы.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'booking.webhook.url' => 'https://crm.example/hooks/booking',
            'booking.webhook.secret' => 'test-secret',
        ]);
    }

    /**
     * Создание и отмена записи шлют подписанный JSON (очередь в тестах синхронная).
     *
     * @return void
     */
    public function test_booking_events_are_sent_with_signature(): void
    {
        Http::fake();
        $schedule = Schedule::factory()->everyDay()->create();
        $client = User::factory()->create(['first_name' => 'Иван']);
        $bookings = app(BookingManager::class);

        $booking = $bookings->book($schedule, $client, CarbonImmutable::parse('2027-01-05 10:00'));
        $bookings->cancel($booking);

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request->url() === 'https://crm.example/hooks/booking'
            && $request['event'] === 'booking.created'
            && $request['booking']['id'] === $booking->id
            && $request['booking']['client']['phone'] === $client->phone
            && $request->header('X-Signature')[0] === HttpBookingWebhook::sign($request->body(), 'test-secret'));
        Http::assertSent(fn (Request $request) => $request['event'] === 'booking.cancelled');
    }

    /**
     * Имитация внешней системы принимает webhook и проверяет подпись.
     *
     * @return void
     */
    public function test_sink_stores_call_and_checks_signature(): void
    {
        $body = json_encode(['event' => 'booking.created', 'booking' => [
            'id' => 1, 'client' => ['name' => 'Иван Петров', 'phone' => '77011234567'],
        ]]);

        $this->call('POST', '/webhook-sink', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SIGNATURE' => HttpBookingWebhook::sign($body, 'test-secret'),
        ], $body)->assertOk();

        $this->call('POST', '/webhook-sink', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SIGNATURE' => 'forged',
        ], $body)->assertUnauthorized();

        $this->assertSame(1, WebhookCall::count(), 'запрос с чужой подписью не сохраняется');
        $this->get('/webhooks')
            ->assertOk()
            ->assertSee('booking.created')
            ->assertDontSee('77011234567')
            ->assertDontSee('Иван Петров')
            ->assertSee('***67');
    }
}
