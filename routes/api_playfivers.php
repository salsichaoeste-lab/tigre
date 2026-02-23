<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Middleware\VerifyWebhookSecret;

// PlayFivers webhook endpoints
Route::post('/webhook/balance', [WebhookController::class, 'balance'])->middleware(VerifyWebhookSecret::class);
Route::post('/webhook/transaction', [WebhookController::class, 'handle'])->middleware(VerifyWebhookSecret::class);
