<?php

namespace App\Http\Controllers;

use App\Models\WebhookCall;
use App\Services\HttpBookingWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Локальная имитация внешней системы: принимает webhook-и и показывает журнал. */
class WebhookSinkController extends Controller
{
    /**
     * Принимает webhook и сохраняет его вместе с результатом проверки подписи.
     *
     * @param  Request  $request  HTTP-запрос
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $expected = HttpBookingWebhook::sign($request->getContent(), config('booking.webhook.secret'));

        $call = WebhookCall::create([
            'event' => (string) $request->input('event', 'unknown'),
            'payload' => $request->json()->all(),
            'signature_valid' => hash_equals($expected, (string) $request->header('X-Signature')),
        ]);

        // Как настоящая внешняя система: чужую подпись отклоняем (запрос всё равно попадает в журнал).
        return response()->json(['ok' => $call->signature_valid], $call->status());
    }

    /**
     * Журнал последних принятых webhook-ов.
     *
     * @return View
     */
    public function index(): View
    {
        return view('webhooks.index', [
            'calls' => WebhookCall::latest('id')->limit(50)->get(),
            'url' => config('booking.webhook.url'),
        ]);
    }
}
