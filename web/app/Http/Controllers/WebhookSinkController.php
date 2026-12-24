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
    /** Сколько последних запросов хранить в журнале. */
    private const KEEP = 200;

    /**
     * Принимает webhook: запрос без верной подписи отклоняется и не сохраняется.
     *
     * @param  Request  $request  HTTP-запрос
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $secret = (string) config('booking.webhook.secret');
        $signature = (string) $request->header('X-Signature');

        if ($secret === '' || ! hash_equals(HttpBookingWebhook::sign($request->getContent(), $secret), $signature)) {
            return response()->json(['ok' => false], 401);
        }

        WebhookCall::create([
            'event' => mb_substr((string) $request->input('event', 'unknown'), 0, 50),
            'payload' => $request->json()->all(),
            'signature_valid' => true,
        ]);

        // Журнал не растёт бесконечно.
        WebhookCall::where('id', '<=', WebhookCall::max('id') - self::KEEP)->delete();

        return response()->json(['ok' => true]);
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
