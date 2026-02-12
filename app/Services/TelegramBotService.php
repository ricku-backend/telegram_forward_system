<?php

namespace App\Services;

use App\Models\TelegramBot;
use App\Models\ForwardKeyword;
use App\Models\ForwardLog;
use App\Models\ScheduledForward;
use Telegram\Bot\Api;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TelegramBotService
{
    protected $telegram;

    public function __construct()
    {
        $this->telegram = new Api();
    }

    /**
     * Set webhook for bot
     */
    public function setWebhook(TelegramBot $bot)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);
            
            $url = route('telegram.webhook', ['webhook_token' => $bot->webhook_token]);
            
            $response = $this->telegram->setWebhook([
                'url' => $url,
                'allowed_updates' => ['message', 'edited_message'],
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Webhook setup failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Remove webhook for bot
     */
    public function removeWebhook(TelegramBot $bot)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);
            return $this->telegram->removeWebhook();
        } catch (\Exception $e) {
            Log::error('Webhook removal failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get bot information
     */
    public function getBotInfo(TelegramBot $bot)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);
            return $this->telegram->getMe();
        } catch (\Exception $e) {
            Log::error('Get bot info failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process incoming webhook update
     */
    public function processWebhook($update, TelegramBot $bot)
{
    try {
        $message = $update->getMessage();
        
        if (!$message) {
            return;
        }

        // Check both text AND caption (for media messages)
        $text = $message->getText() ?? $message->getCaption() ?? '';
        
        // Log incoming message for debugging
        Log::info('Received message', [
            'chat_id' => $message->getChat()->getId(),
            'chat_type' => $message->getChat()->getType(),
            'from_user' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
            'text' => $text,
            'is_reply' => $message->getReplyToMessage() ? true : false,
        ]);
        
        // Check for schedule keyword first
        if ($this->containsScheduleKeyword($text)) {
            $this->handleScheduledMessage($message, $bot, $text);
            return;
        }

        // Check for forward keywords
        $keywords = ForwardKeyword::where('telegram_bot_id', $bot->id)
            ->where('is_active', true)
            ->get();

        foreach ($keywords as $keyword) {
            if (stripos($text, $keyword->keyword) !== false) {
                // Check if this is a reply to another message
                if ($message->getReplyToMessage()) {
                    // Forward the ORIGINAL message (the one being replied to)
                    $originalMessage = $message->getReplyToMessage();
                    $messageType = $this->getMessageType($originalMessage);
                    $this->forwardMessage($originalMessage, $keyword, $bot, $messageType);
                    
                    Log::info('Forwarded replied-to message', [
                        'original_message_id' => $originalMessage->getMessageId(),
                        'reply_from' => $message->getFrom()->getUsername(),
                    ]);
                } else {
                    // Forward the current message (normal behavior)
                    $messageType = $this->getMessageType($message);
                    $this->forwardMessage($message, $keyword, $bot, $messageType);
                }
            }
        }

    } catch (\Exception $e) {
        Log::error('Webhook processing failed: ' . $e->getMessage());
    }
}


    /**
     * Forward message to target groups
     */
    protected function forwardMessage($message, ForwardKeyword $keyword, TelegramBot $bot, $messageType)
    {
        $this->telegram->setAccessToken($bot->bot_token);
        
        $targetGroups = $keyword->getTargetGroups();
        $forwardedTo = [];

        foreach ($targetGroups as $group) {
            if (!$group->is_active) {
                continue;
            }

            try {
                // Forward the message (works for ALL message types)
                $this->telegram->forwardMessage([
                    'chat_id' => $group->group_chat_id,
                    'from_chat_id' => $message->getChat()->getId(),
                    'message_id' => $message->getMessageId(),
                ]);

                $forwardedTo[] = $group->group_chat_id;

                Log::info("Forwarded {$messageType} to group {$group->group_name}");

            } catch (\Exception $e) {
                Log::error("Failed to forward to group {$group->group_name}: " . $e->getMessage());
            }
        }

        // Log the forward
        if (!empty($forwardedTo)) {
            $this->logForward($message, $keyword, $bot, $forwardedTo, $messageType);
        }
    }

    /**
     * Handle scheduled message
     */
    protected function handleScheduledMessage($message, TelegramBot $bot, $text)
    {
        // Parse schedule time from message
        // Example format: #schedule 2026-02-10 15:00 Your message here
        preg_match('/#schedule\s+(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2})\s+(.+)/i', $text, $matches);
        
        if (count($matches) < 3) {
            // Invalid format, send help message
            $this->sendMessage($bot, $message->getChat()->getId(), 
                "Invalid format. Use: #schedule YYYY-MM-DD HH:MM Your message");
            return;
        }

        $scheduledTime = $matches[1];
        $messageContent = $matches[2];

        // Get default forward groups
        $defaultKeyword = ForwardKeyword::where('telegram_bot_id', $bot->id)
            ->where('keyword', '#forward')
            ->first();

        if (!$defaultKeyword) {
            $this->sendMessage($bot, $message->getChat()->getId(), 
                "No default forward groups configured.");
            return;
        }

        // Create scheduled forward
        ScheduledForward::create([
            'telegram_bot_id' => $bot->id,
            'keyword' => '#schedule',
            'message_content' => $messageContent,
            'target_group_ids' => $defaultKeyword->target_group_ids,
            'created_by_user_id' => $message->getFrom()->getId(),
            'created_by_username' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
            'scheduled_at' => Carbon::parse($scheduledTime),
            'is_sent' => false,
        ]);

        $this->sendMessage($bot, $message->getChat()->getId(), 
            "✅ Message scheduled for {$scheduledTime}");
    }

    /**
     * Send message
     */
    public function sendMessage(TelegramBot $bot, $chatId, $text)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);
            
            return $this->telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => $text,
            ]);
        } catch (\Exception $e) {
            Log::error('Send message failed: ' . $e->getMessage());
        }
    }

    /**
     * Log forward activity
     */
    protected function logForward($message, ForwardKeyword $keyword, TelegramBot $bot, array $forwardedTo, $messageType)
{
    try {
        $logData = [
            'telegram_bot_id' => $bot->id,
            'from_chat_id' => (string) $message->getChat()->getId(),
            'from_user_id' => (string) $message->getFrom()->getId(),
            'from_username' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
            'to_group_ids' => $forwardedTo,
            'keyword_used' => $keyword->keyword,
            'message_content' => $message->getText() ?? $message->getCaption() ?? "[{$messageType}]",
            'message_type' => $messageType,
            'message_id' => $message->getMessageId(),
            'forwarded_at' => now(),
        ];

        Log::info('Creating ForwardLog', $logData);

        $log = ForwardLog::create($logData);

        Log::info('ForwardLog created successfully!', ['id' => $log->id]);

        return $log;

    } catch (\Exception $e) {
        Log::error('FAILED to create ForwardLog', [
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ]);
        throw $e; // Re-throw to see the error
    }
}


    /**
     * Get message type
     */
    protected function getMessageType($message)
    {
        if ($message->getPhoto()) return 'photo';
        if ($message->getVideo()) return 'video';
        if ($message->getDocument()) return 'document';
        if ($message->getAudio()) return 'audio';
        if ($message->getVoice()) return 'voice';
        if ($message->getVideoNote()) return 'video_note'; // ADDED
        if ($message->getAnimation()) return 'animation'; // ADDED (GIFs)
        if ($message->getSticker()) return 'sticker';
        if ($message->getLocation()) return 'location'; // ADDED
        if ($message->getContact()) return 'contact'; // ADDED
        return 'text';
    }

    /**
     * Check if text contains schedule keyword
     */
    protected function containsScheduleKeyword($text)
    {
        return stripos($text, '#schedule') !== false;
    }
}
