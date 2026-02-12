<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use App\Services\TelegramBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;

class TelegramWebhookController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramBotService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    public function handle(Request $request, $webhook_token)
    {
        try {
            // Find bot by webhook token
            $bot = TelegramBot::where('webhook_token', $webhook_token)
                ->where('is_active', true)
                ->first();

            if (!$bot) {
                Log::warning('Invalid webhook token: ' . $webhook_token);
                return response()->json(['error' => 'Invalid webhook token'], 404);
            }

            // Parse webhook update
            $telegram = new Api($bot->bot_token);
            $update = $telegram->getWebhookUpdate();

            // Process the update
            $this->telegramService->processWebhook($update, $bot);

            return response()->json(['ok' => true]);

        } catch (\Exception $e) {
            Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal error'], 500);
        }
    }
}
