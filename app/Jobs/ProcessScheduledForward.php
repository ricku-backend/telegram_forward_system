<?php

namespace App\Jobs;

use App\Models\ScheduledForward;
use App\Models\TelegramGroup;
use App\Services\TelegramBotService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;

class ProcessScheduledForward implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $scheduledForward;

    public function __construct(ScheduledForward $scheduledForward)
    {
        $this->scheduledForward = $scheduledForward;
    }

    public function handle(): void
    {
        try {
            $scheduled = $this->scheduledForward;
            $bot = $scheduled->telegramBot;

            if (!$bot || !$bot->is_active) {
                Log::warning("Bot not active for scheduled forward #{$scheduled->id}");
                return;
            }

            $telegram = new Api($bot->bot_token);
            $targetGroups = TelegramGroup::whereIn('id', $scheduled->target_group_ids)
                ->where('is_active', true)
                ->get();

            $sentTo = [];

            foreach ($targetGroups as $group) {
                try {
                    $telegram->sendMessage([
                        'chat_id' => $group->group_chat_id,
                        'text' => $scheduled->message_content,
                    ]);

                    $sentTo[] = $group->group_chat_id;

                } catch (\Exception $e) {
                    Log::error("Failed to send scheduled message to group {$group->group_name}: " . $e->getMessage());
                }
            }

            // Mark as sent
            $scheduled->update([
                'is_sent' => true,
                'sent_at' => now(),
            ]);

            Log::info("Scheduled forward #{$scheduled->id} sent to " . count($sentTo) . " groups");

        } catch (\Exception $e) {
            Log::error("Scheduled forward processing failed: " . $e->getMessage());
            throw $e;
        }
    }
}
