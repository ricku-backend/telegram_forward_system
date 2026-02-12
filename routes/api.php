<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramWebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Telegram webhook endpoin
Route::post('/telegram/webhook/{webhook_token}', [TelegramWebhookController::class, 'handle'])
    ->name('telegram.webhook');
