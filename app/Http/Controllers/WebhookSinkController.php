<?php

namespace App\Http\Controllers;

use App\Models\WebhookCall;
use App\Services\HttpBookingWebhook;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Локальная имитация внешней системы: принимает webhook-и и показывает журнал. */
class WebhookSinkController extends Controller
{
    public function store(Request $request, #[Config('booking.webhook.secret')] string $secret): JsonResponse
    {
        $expected = HttpBookingWebhook::sign($request->getContent(), $secret);

        WebhookCall::create([
            'event' => (string) $request->input('event', 'unknown'),
            'payload' => $request->json()->all(),
            'signature_valid' => hash_equals($expected, (string) $request->header('X-Signature')),
        ]);

        return response()->json(['ok' => true]);
    }

    public function index(): View
    {
        return view('webhooks.index', ['calls' => WebhookCall::latest('id')->limit(50)->get()]);
    }
}
