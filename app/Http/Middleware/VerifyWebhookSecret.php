<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyWebhookSecret
{
    public function handle(Request $request, Closure $next)
    {
        $secret = $request->header('X-Playfivers-Secret') ?? $request->header('X-Webhook-Secret');
        if (empty($secret) || $secret !== config('services.playfivers.webhook_secret')) {
            return response()->json(['error' => 'invalid_secret'], 403);
        }
        return $next($request);
    }
}
