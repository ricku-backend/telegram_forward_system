<?php

namespace App\Services;

use App\Events\MessageForwarded;
use App\Events\NewAuditLog;
use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use App\Models\TelegramDetectedChat;
use App\Models\ForwardKeyword;
use App\Models\ForwardLog;
use App\Models\ScheduledForward;
use App\Models\User;
use Telegram\Bot\Api;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TelegramBotService
{
    protected $telegram;
    protected $channelService;

    public function __construct(ChannelService $channelService)
    {
        $this->telegram = new Api();
        $this->channelService = $channelService;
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
                'allowed_updates' => ['message', 'edited_message', 'my_chat_member', 'chat_member', 'channel_post'],
            ]);

            $this->setBotCommands($bot);

            return $response;
        } catch (\Exception $e) {
            Log::error('Webhook setup failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Set bot commands for auto-suggest when user types /
     */
    public function setBotCommands(TelegramBot $bot)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);

            $commands = [
                ['command' => 'getid', 'description' => 'Get chat ID, user ID, and topic ID'],
                ['command' => 'keywords', 'description' => 'List all available forward keywords'],
                ['command' => 'schedule', 'description' => 'Schedule a message: /schedule YYYY-MM-DD HH:MM message'],
            ];

            $keywords = ForwardKeyword::where('telegram_bot_id', $bot->id)
                ->where('is_active', true)
                ->get();

            foreach ($keywords as $keyword) {
                $cmd = strtolower(ltrim($keyword->keyword, '/'));
                if (preg_match('/^[a-z0-9_]+$/', $cmd) && strlen($cmd) <= 32) {
                    $targetCount = count($keyword->target_group_ids ?? []) + count($keyword->target_channel_ids ?? []);

                    $topicTargets = $keyword->getTargetGroups()->filter(fn($g) => $g->message_thread_id && $g->topic_name);
                    $topicList = $topicTargets->pluck('topic_name')->unique()->implode(', ');

                    $desc = "Forward to {$targetCount} target(s)";
                    if ($topicList) {
                        $desc .= ". Topics: {$topicList}";
                    }
                    $desc = mb_substr($desc, 0, 256);

                    $commands[] = [
                        'command' => $cmd,
                        'description' => $desc,
                    ];
                }
            }

            $commands = array_slice($commands, 0, 100);
            $this->telegram->setMyCommands(['commands' => json_encode($commands)]);
        } catch (\Exception $e) {
            Log::warning('Failed to set bot commands: ' . $e->getMessage());
        }
    }

    /**
     * Remove webhook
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
     * Get bot info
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
     * Process incoming webhook update.
     */
    public function processWebhook($update, TelegramBot $bot, array $rawData = [])
    {
        try {
            if (isset($rawData['my_chat_member'])) {
                $this->handleMyChatMember($rawData['my_chat_member'], $bot);
                $this->channelService->handleBotMembershipUpdate($rawData['my_chat_member'], $bot);
                return;
            }

            if (isset($rawData['chat_member'])) {
                $this->channelService->handleChatMemberUpdate($rawData['chat_member'], $bot);
                return;
            }

            if (isset($rawData['channel_post'])) {
                $this->channelService->handleChannelPost([
                    'bot' => $bot,
                    'update' => $rawData['channel_post'],
                ]);
                return;
            }

            $message = $update->getMessage();
            if (!$message) {
                return;
            }

            $rawMessage = $rawData['message'] ?? [];
            $threadId = $rawMessage['message_thread_id'] ?? null;
            $isTopicMessage = $rawMessage['is_topic_message'] ?? false;
            $isForum = $rawMessage['chat']['is_forum'] ?? false;
            $forumTopicCreated = $rawMessage['forum_topic_created'] ?? null;

            $this->autoDetectChat($message, $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated);

            $text = $message->getText() ?? $message->getCaption() ?? '';

            Log::info('Received message', [
                'chat_id' => $message->getChat()->getId(),
                'message_id' => $message->getMessageId(),
                'chat_type' => $message->getChat()->getType(),
                'from_user' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
                'text' => $text,
                'message_thread_id' => $threadId,
                'is_topic_message' => $isTopicMessage,
                'is_forum' => $isForum,
            ]);

            if ($this->isGetIdCommand($text)) {
                $this->handleGetIdCommand($message, $bot, $threadId, $isForum);
                return;
            }

            if ($this->isKeywordsCommand($text)) {
                $this->handleKeywordsCommand($message, $bot, $threadId);
                return;
            }

            if ($this->containsScheduleKeyword($text)) {
                $this->handleScheduledMessage($message, $bot, $text);
                return;
            }

            $this->processKeywords($message, $bot, $text);

        } catch (\Exception $e) {
            Log::error('Webhook processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Process keywords with topic support.
     */
    protected function processKeywords($message, TelegramBot $bot, $text)
    {
        $keywords = ForwardKeyword::where('telegram_bot_id', $bot->id)
            ->where('is_active', true)
            ->get();

        $matchedAnyKeyword = false;

        foreach ($keywords as $keyword) {
            $kwBase = ltrim($keyword->keyword, '/');
            $kwBaseEscaped = preg_quote($kwBase, '/');

            $topicName = null;
            $matched = false;

            if (preg_match('/\/' . $kwBaseEscaped . '(?:@\S+)?=(\S+)/i', $text, $matches)) {
                $topicName = trim($matches[1]);
                $matched = true;
                Log::info("Keyword matched with topic (= separator)", [
                    'keyword' => $keyword->keyword,
                    'topic' => $topicName,
                ]);
            } elseif (preg_match('/\/' . $kwBaseEscaped . '(?:@\S+)?\s+(\S+)/i', $text, $matches)) {
                $possibleTopic = trim($matches[1]);
                $topicExists = $this->topicExistsForKeyword($keyword, $possibleTopic);

                if ($topicExists) {
                    $topicName = $possibleTopic;
                    $matched = true;
                    Log::info("Keyword matched with topic (space separator)", [
                        'keyword' => $keyword->keyword,
                        'topic' => $topicName,
                    ]);
                } else {
                    $matched = true;
                    Log::info("Keyword matched without topic (text after is not a topic name)", [
                        'keyword' => $keyword->keyword,
                        'text_after' => $possibleTopic,
                    ]);
                }
            } elseif (preg_match('/\/' . $kwBaseEscaped . '(?:@\S+)?(?:\s*$|\s)/im', $text)) {
                $matched = true;
                Log::info("Keyword matched without topic", [
                    'keyword' => $keyword->keyword,
                ]);
            }

            if ($matched) {
                $matchedAnyKeyword = true;
                if ($message->getReplyToMessage()) {
                    $originalMessage = $message->getReplyToMessage();
                    $messageType = $this->getMessageType($originalMessage);
                    $forwarded = $this->forwardMessage($originalMessage, $keyword, $bot, $messageType, $topicName);
                } else {
                    $messageType = $this->getMessageType($message);
                    $forwarded = $this->forwardMessage($message, $keyword, $bot, $messageType, $topicName);
                }

                if (!$forwarded) {
                    $hint = "No target received this forward. Ensure this bot is an admin in the target channel and send the command at the start of the message (example: /" . ltrim($kwBase, '/') . ").";
                    $this->sendMessage($bot, $message->getChat()->getId(), $hint);
                }
            }
        }

        if (!$matchedAnyKeyword && str_contains($text, '/')) {
            Log::info('No keyword matched for slash message', [
                'chat_id' => $message->getChat()->getId(),
                'message_id' => $message->getMessageId(),
                'text' => $text,
                'known_keywords' => $keywords->pluck('keyword')->values()->all(),
            ]);
        }
    }

    /**
     * Check if a topic name exists in the target groups for a keyword.
     */
    protected function topicExistsForKeyword(ForwardKeyword $keyword, string $topicName): bool
    {
        $targetGroups = $keyword->getTargetGroups();

        $match = $targetGroups->first(function ($group) use ($topicName) {
            return $group->topic_name && strcasecmp($group->topic_name, $topicName) === 0;
        });

        if ($match) return true;

        $chatIds = $targetGroups->pluck('group_chat_id')->unique();
        return TelegramGroup::where('telegram_bot_id', $keyword->telegram_bot_id)
            ->whereIn('group_chat_id', $chatIds)
            ->whereRaw('LOWER(topic_name) = ?', [strtolower($topicName)])
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Forward message with topic support.
     */
    protected function forwardMessage($message, ForwardKeyword $keyword, TelegramBot $bot, $messageType, ?string $topicName = null): bool
    {
        $this->telegram->setAccessToken($bot->bot_token);

        $targetGroups = $this->resolveTargetGroups($keyword, $topicName);
        $targetChannels = $keyword->getTargetChannels($bot->id);
        $forwardedTo = [];

        Log::info('Forward attempt started', [
            'bot_id' => $bot->id,
            'keyword' => $keyword->keyword,
            'source_chat_id' => $message->getChat()->getId(),
            'source_message_id' => $message->getMessageId(),
            'topic_name' => $topicName,
            'target_groups_count' => $targetGroups->count(),
            'target_channels_count' => $targetChannels->count(),
        ]);

        if ($targetGroups->isEmpty() && $targetChannels->isEmpty()) {
            Log::warning('Forward skipped because no target groups/channels configured', [
                'bot_id' => $bot->id,
                'keyword' => $keyword->keyword,
            ]);
            return false;
        }

        foreach ($targetGroups as $group) {
            if (!$group->is_active) continue;

            try {
                $forwardParams = [
                    'chat_id' => $group->group_chat_id,
                    'from_chat_id' => $message->getChat()->getId(),
                    'message_id' => $message->getMessageId(),
                ];

                if ($group->message_thread_id) {
                    $forwardParams['message_thread_id'] = (int) $group->message_thread_id;
                }

                $this->telegram->forwardMessage($forwardParams);
                $forwardedTo[] = $group->group_chat_id;

                $topicInfo = $group->message_thread_id ? " → {$group->topic_name}" : '';
                Log::info("Forwarded {$messageType} to {$group->group_name}{$topicInfo}");

            } catch (\Exception $e) {
                Log::error("Failed to forward to {$group->group_name}: " . $e->getMessage());
            }
        }

        foreach ($targetChannels as $channel) {
            if (!$channel->is_active || empty($channel->channel_id)) {
                continue;
            }

            try {
                $this->telegram->forwardMessage([
                    'chat_id' => $channel->channel_id,
                    'from_chat_id' => $message->getChat()->getId(),
                    'message_id' => $message->getMessageId(),
                ]);

                $forwardedTo[] = $channel->channel_id;
                Log::info("Forwarded {$messageType} to channel {$channel->channel_name}");
            } catch (\Exception $e) {
                try {
                    // Fallback for protected/restricted chats where forwardMessage is blocked.
                    $this->telegram->copyMessage([
                        'chat_id' => $channel->channel_id,
                        'from_chat_id' => $message->getChat()->getId(),
                        'message_id' => $message->getMessageId(),
                    ]);

                    $forwardedTo[] = $channel->channel_id;
                    Log::info("Copied {$messageType} to channel {$channel->channel_name} after forward fallback");
                } catch (\Exception $copyError) {
                    Log::error("Failed to forward/copy to channel {$channel->channel_name}: " . $copyError->getMessage());
                }
            }
        }

        if (!empty($forwardedTo)) {
            $this->logForward($message, $keyword, $bot, $forwardedTo, $messageType);
            return true;
        }

        Log::warning('Forward attempt completed with zero deliveries', [
            'bot_id' => $bot->id,
            'keyword' => $keyword->keyword,
            'source_chat_id' => $message->getChat()->getId(),
            'source_message_id' => $message->getMessageId(),
        ]);

        return false;
    }

    /**
     * Resolve target groups based on topic name.
     */
    protected function resolveTargetGroups(ForwardKeyword $keyword, ?string $topicName)
    {
        $allTargetGroups = $keyword->getTargetGroups();

        if (!$topicName) {
            return $allTargetGroups;
        }

        $matched = $allTargetGroups->filter(function ($group) use ($topicName) {
            return $group->topic_name && strcasecmp($group->topic_name, $topicName) === 0;
        });

        if ($matched->isNotEmpty()) {
            return $matched;
        }

        $chatIds = $allTargetGroups->pluck('group_chat_id')->unique();
        $topicGroups = TelegramGroup::where('telegram_bot_id', $keyword->telegram_bot_id)
            ->whereIn('group_chat_id', $chatIds)
            ->whereRaw('LOWER(topic_name) = ?', [strtolower($topicName)])
            ->where('is_active', true)
            ->get();

        if ($topicGroups->isNotEmpty()) {
            return $topicGroups;
        }

        Log::warning("No topic match for '{$topicName}', forwarding to all targets");
        return $allTargetGroups;
    }

    /**
     * /getid command handler.
     */
    protected function handleGetIdCommand($message, TelegramBot $bot, $threadId = null, $isForum = false)
    {
        $this->telegram->setAccessToken($bot->bot_token);

        $chat = $message->getChat();
        $from = $message->getFrom();

        $info = "📋 *ID Information*\n\n";
        $info .= "👤 *Your User ID:* `{$from->getId()}`\n";
        if ($from->getUsername()) {
            $info .= "👤 *Username:* @{$from->getUsername()}\n";
        }
        $info .= "💬 *Chat ID:* `{$chat->getId()}`\n";
        $info .= "📝 *Chat Type:* `{$chat->getType()}`\n";
        if ($chat->getTitle()) {
            $info .= "📌 *Chat Title:* {$chat->getTitle()}\n";
        }
        if ($isForum) {
            $info .= "🏷️ *Forum Group:* Yes\n";
        }
        if ($threadId) {
            $info .= "🧵 *Topic/Thread ID:* `{$threadId}`\n";
        } elseif ($isForum) {
            $info .= "🧵 _Send /getid inside a specific topic to get its Thread ID_\n";
        }

        $reply = $message->getReplyToMessage();
        if ($reply && $reply->getFrom()) {
            $replyFrom = $reply->getFrom();
            $info .= "\n📨 *Replied-to User ID:* `{$replyFrom->getId()}`\n";
            if ($replyFrom->getUsername()) {
                $info .= "📨 *Replied-to Username:* @{$replyFrom->getUsername()}\n";
            }
        }

        $sendParams = [
            'chat_id' => $chat->getId(),
            'text' => $info,
            'parse_mode' => 'Markdown',
        ];
        if ($threadId) {
            $sendParams['message_thread_id'] = (int) $threadId;
        }

        try {
            $this->telegram->sendMessage($sendParams);
        } catch (\Exception $e) {
            Log::error('Failed to send /getid: ' . $e->getMessage());
        }
    }

    /**
     * /keywords command handler.
     */
    protected function handleKeywordsCommand($message, TelegramBot $bot, $threadId = null)
    {
        $this->telegram->setAccessToken($bot->bot_token);

        $keywords = ForwardKeyword::where('telegram_bot_id', $bot->id)
            ->where('is_active', true)
            ->get();

        if ($keywords->isEmpty()) {
            $text = "📋 No active keywords configured.";
        } else {
            $text = "📋 *Available Commands*\n\n";
            foreach ($keywords as $keyword) {
                $groupCount = count($keyword->target_group_ids ?? []);
                $channelCount = count($keyword->target_channel_ids ?? []);
                $text .= "• `{$keyword->keyword}` → {$groupCount} group(s), {$channelCount} channel(s)\n";

                $topicTargets = $keyword->getTargetGroups()->filter(fn($g) => $g->message_thread_id && $g->topic_name);
                foreach ($topicTargets as $topic) {
                    $text .= "  └ `{$keyword->keyword} {$topic->topic_name}` or `{$keyword->keyword}={$topic->topic_name}`\n";
                }
            }
            $text .= "\n💡 *Usage:*\n";
            $text .= "• `/command` — Forward to all groups\n";
            $text .= "• `/command TopicName` — Forward to specific topic\n";
            $text .= "• `/command=TopicName` — Same as above\n";
            $text .= "• Reply to a message with the command to forward it";
        }

        $sendParams = [
            'chat_id' => $message->getChat()->getId(),
            'text' => $text,
            'parse_mode' => 'Markdown',
        ];
        if ($threadId) {
            $sendParams['message_thread_id'] = (int) $threadId;
        }

        try {
            $this->telegram->sendMessage($sendParams);
        } catch (\Exception $e) {
            Log::error('Failed to send /keywords: ' . $e->getMessage());
        }
    }

    /**
     * Auto-detect chat and topics.
     */
    protected function autoDetectChat($message, TelegramBot $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated)
    {
        try {
            $chat = $message->getChat();
            $chatId = (string) $chat->getId();
            $chatType = $chat->getType();

            $detectedChat = TelegramDetectedChat::updateOrCreate(
                ['telegram_bot_id' => $bot->id, 'chat_id' => $chatId],
                [
                    'chat_type' => $chatType,
                    'chat_title' => $chat->getTitle(),
                    'username' => $chat->getUsername(),
                    'first_name' => $chat->getFirstName(),
                    'last_name' => $chat->getLastName(),
                    'is_forum' => $isForum,
                    'last_seen_at' => now(),
                ]
            );

            if ($isTopicMessage && $threadId) {
                $topics = $detectedChat->topics ?? [];
                $topicName = $forumTopicCreated['name'] ?? null;

                $topicExists = false;
                foreach ($topics as &$topic) {
                    if ($topic['id'] == $threadId) {
                        $topicExists = true;
                        if ($topicName) $topic['name'] = $topicName;
                        $topic['last_seen_at'] = now()->toIsoString();
                        break;
                    }
                }
                if (!$topicExists) {
                    $topics[] = [
                        'id' => $threadId,
                        'name' => $topicName ?? "Topic #{$threadId}",
                        'last_seen_at' => now()->toIsoString(),
                    ];
                }
                $detectedChat->update(['topics' => $topics]);

                $existingTopicGroup = TelegramGroup::where('telegram_bot_id', $bot->id)
                    ->where('group_chat_id', $chatId)
                    ->where('message_thread_id', (string) $threadId)
                    ->first();

                if (!$existingTopicGroup) {
                    $groupTitle = $chat->getTitle() ?? 'Group';
                    $tName = $topicName ?? "Topic #{$threadId}";

                    TelegramGroup::create([
                        'telegram_bot_id' => $bot->id,
                        'group_name' => "{$groupTitle} → {$tName}",
                        'group_chat_id' => $chatId,
                        'message_thread_id' => (string) $threadId,
                        'topic_name' => $tName,
                        'is_forum' => true,
                        'group_type' => $chatType,
                        'is_active' => true,
                        'auto_detected' => true,
                        'last_activity_at' => now(),
                    ]);

                    Log::info("Auto-created topic group: {$groupTitle} → {$tName} (thread:{$threadId})");
                }
            }

            $from = $message->getFrom();
            if ($from) {
                $senderChat = TelegramDetectedChat::updateOrCreate(
                    ['telegram_bot_id' => $bot->id, 'chat_id' => (string) $from->getId()],
                    [
                        'chat_type' => 'private',
                        'username' => $from->getUsername(),
                        'first_name' => $from->getFirstName(),
                        'last_name' => $from->getLastName(),
                        'is_forum' => false,
                        'last_seen_at' => now(),
                    ]
                );

                $this->fetchTelegramProfilePhoto($bot, (string) $from->getId(), $senderChat);
            }

            TelegramGroup::where('telegram_bot_id', $bot->id)
                ->where('group_chat_id', $chatId)
                ->whereNull('message_thread_id')
                ->update([
                    'is_forum' => $isForum,
                    'group_type' => $chatType,
                    'last_activity_at' => now(),
                ]);

        } catch (\Exception $e) {
            Log::warning('Auto-detect failed: ' . $e->getMessage());
        }
    }

    /**
     * Fetch and store Telegram user's profile photo.
     * Only re-fetches if older than 24 hours.
     */
    protected function fetchTelegramProfilePhoto(TelegramBot $bot, string $userId, TelegramDetectedChat $detectedChat)
    {
        try {
            if ($detectedChat->profile_photo_url && $detectedChat->updated_at && $detectedChat->updated_at->diffInHours(now()) < 24) {
                return;
            }

            $this->telegram->setAccessToken($bot->bot_token);

            $response = $this->telegram->getUserProfilePhotos([
                'user_id' => $userId,
                'limit' => 1,
            ]);

            $photos = $response->get('photos') ?? [];
            $totalCount = $response->get('total_count') ?? 0;

            if ($totalCount > 0 && !empty($photos)) {
                $photoSizes = $photos[0];
                $photoSize = $photoSizes[min(1, count($photoSizes) - 1)] ?? $photoSizes[0];
                $fileId = $photoSize['file_id'];

                if ($detectedChat->profile_photo_file_id === $fileId) {
                    $detectedChat->touch();
                    return;
                }

                $file = $this->telegram->getFile(['file_id' => $fileId]);
                $filePath = $file->get('file_path');

                if ($filePath) {
                    $photoUrl = "https://api.telegram.org/file/bot{$bot->bot_token}/{$filePath}";
                    $localPath = $this->downloadTelegramPhoto($photoUrl, $userId);

                    if ($localPath) {
                        if ($detectedChat->profile_photo_url && Storage::disk('public')->exists($detectedChat->profile_photo_url)) {
                            Storage::disk('public')->delete($detectedChat->profile_photo_url);
                        }

                        $detectedChat->update([
                            'profile_photo_url' => $localPath,
                            'profile_photo_file_id' => $fileId,
                        ]);

                        Log::info("Fetched Telegram profile photo for user {$userId}");
                    }
                }
            } else {
                if ($detectedChat->profile_photo_url) {
                    if (Storage::disk('public')->exists($detectedChat->profile_photo_url)) {
                        Storage::disk('public')->delete($detectedChat->profile_photo_url);
                    }
                    $detectedChat->update([
                        'profile_photo_url' => null,
                        'profile_photo_file_id' => null,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch profile photo for user {$userId}: " . $e->getMessage());
        }
    }

    /**
     * Download a Telegram photo and store it locally.
     */
    protected function downloadTelegramPhoto(string $url, string $userId): ?string
    {
        try {
            $context = stream_context_create([
                'http' => ['timeout' => 5],
                'ssl' => ['verify_peer' => false],
            ]);

            $contents = @file_get_contents($url, false, $context);
            if (!$contents) return null;

            $filename = "telegram_avatars/{$userId}_" . time() . '.jpg';
            Storage::disk('public')->put($filename, $contents);

            return $filename;
        } catch (\Exception $e) {
            Log::warning("Failed to download Telegram photo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle bot added/removed from chat.
     */
    protected function handleMyChatMember($myChatMember, TelegramBot $bot)
    {
        try {
            $chat = $myChatMember['chat'];
            $newStatus = $myChatMember['new_chat_member']['status'] ?? '';
            $chatId = (string) $chat['id'];
            $chatType = $chat['type'] ?? 'unknown';
            $chatTitle = $chat['title'] ?? null;
            $isForum = $chat['is_forum'] ?? false;

            if (in_array($newStatus, ['member', 'administrator'])) {
                TelegramDetectedChat::updateOrCreate(
                    ['telegram_bot_id' => $bot->id, 'chat_id' => $chatId],
                    [
                        'chat_type' => $chatType,
                        'chat_title' => $chatTitle,
                        'username' => $chat['username'] ?? null,
                        'is_forum' => $isForum,
                        'last_seen_at' => now(),
                    ]
                );

                $existing = TelegramGroup::where('telegram_bot_id', $bot->id)
                    ->where('group_chat_id', $chatId)
                    ->whereNull('message_thread_id')
                    ->first();

                if (!$existing && in_array($chatType, ['group', 'supergroup'])) {
                    TelegramGroup::create([
                        'telegram_bot_id' => $bot->id,
                        'group_name' => $chatTitle ?? 'Group ' . $chatId,
                        'group_chat_id' => $chatId,
                        'is_forum' => $isForum,
                        'group_type' => $chatType,
                        'is_active' => true,
                        'auto_detected' => true,
                        'last_activity_at' => now(),
                    ]);
                }
            } elseif (in_array($newStatus, ['left', 'kicked'])) {
                TelegramDetectedChat::where('telegram_bot_id', $bot->id)
                    ->where('chat_id', $chatId)
                    ->delete();
            }
        } catch (\Exception $e) {
            Log::warning('Handle my_chat_member failed: ' . $e->getMessage());
        }
    }

    protected function isGetIdCommand($text): bool
    {
        $text = trim(strtolower($text));
        return $text === '/getid' || str_starts_with($text, '/getid@') || str_starts_with($text, '/getid ');
    }

    protected function isKeywordsCommand($text): bool
    {
        $text = trim(strtolower($text));
        return $text === '/keywords' || str_starts_with($text, '/keywords@') || str_starts_with($text, '/keywords ');
    }

    protected function containsScheduleKeyword($text)
    {
        $text = trim(strtolower($text));
        return str_starts_with($text, '/schedule');
    }

    protected function handleScheduledMessage($message, TelegramBot $bot, $text)
    {
        preg_match('/\/schedule(?:@\S+)?\s+(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2})\s+(.+)/i', $text, $matches);

        if (count($matches) < 3) {
            $this->sendMessage($bot, $message->getChat()->getId(),
                "Invalid format. Use: /schedule YYYY-MM-DD HH:MM Your message");
            return;
        }

        $scheduledTime = $matches[1];
        $messageContent = $matches[2];

        $defaultKeyword = ForwardKeyword::where('telegram_bot_id', $bot->id)
            ->where('keyword', '/forward')
            ->first();

        if (!$defaultKeyword) {
            $this->sendMessage($bot, $message->getChat()->getId(),
                "No default forward targets configured. Create a /forward keyword first.");
            return;
        }

        ScheduledForward::create([
            'telegram_bot_id' => $bot->id,
            'keyword' => '/schedule',
            'message_content' => $messageContent,
            'target_group_ids' => $defaultKeyword->target_group_ids,
            'target_channel_ids' => $defaultKeyword->target_channel_ids,
            'created_by_user_id' => $message->getFrom()->getId(),
            'created_by_username' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
            'scheduled_at' => Carbon::parse($scheduledTime),
            'is_sent' => false,
        ]);

        $this->sendMessage($bot, $message->getChat()->getId(),
            "✅ Message scheduled for {$scheduledTime}");
    }

    public function sendMessage(TelegramBot $bot, $chatId, $text, $threadId = null)
    {
        try {
            $this->telegram->setAccessToken($bot->bot_token);
            $params = ['chat_id' => $chatId, 'text' => $text];
            if ($threadId) $params['message_thread_id'] = (int) $threadId;
            return $this->telegram->sendMessage($params);
        } catch (\Exception $e) {
            Log::error('Send message failed: ' . $e->getMessage());
        }
    }

    /**
     * Log forward activity — captures media metadata from the message.
     */
    protected function logForward($message, ForwardKeyword $keyword, TelegramBot $bot, array $forwardedTo, $messageType)
    {
        try {
            $fromUserId = (string) $message->getFrom()->getId();
            $senderChat = TelegramDetectedChat::where('telegram_bot_id', $bot->id)
                ->where('chat_id', $fromUserId)
                ->first();

            $avatarUrl = null;
            if ($senderChat && $senderChat->profile_photo_url) {
                $avatarUrl = $senderChat->profile_photo_url;
            }

            // Extract media metadata
            $mediaData = $this->extractMediaData($message, $messageType);

            $log = ForwardLog::create(array_merge([
                'telegram_bot_id' => $bot->id,
                'from_chat_id' => (string) $message->getChat()->getId(),
                'from_user_id' => $fromUserId,
                'from_username' => $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName(),
                'from_avatar_url' => $avatarUrl,
                'to_group_ids' => $forwardedTo,
                'keyword_used' => $keyword->keyword,
                'message_content' => $message->getText() ?? $message->getCaption() ?? "[{$messageType}]",
                'message_type' => $messageType,
                'message_id' => $message->getMessageId(),
                'forwarded_at' => now(),
            ], $mediaData));

            $toGroup = count($forwardedTo) > 0 ? implode(', ', array_map('strval', $forwardedTo)) : 'No target';
            $preview = (string) ($message->getText() ?? $message->getCaption() ?? "[{$messageType}]");

            foreach ($this->recipientUserIdsForCompany((int) $bot->company_id) as $recipientUserId) {
                event(new MessageForwarded(
                    userId: $recipientUserId,
                    bot_id: (int) $bot->id,
                    from_group: (string) $log->from_chat_id,
                    to_group: $toGroup,
                    message_preview: mb_substr($preview, 0, 120),
                    timestamp: now()->toDateTimeString(),
                ));

                event(new NewAuditLog(
                    userId: $recipientUserId,
                    type: 'forward',
                    description: 'Forwarded by ' . ($log->from_username ?: ('User ' . $log->from_user_id)) . ' via ' . $keyword->keyword,
                    created_at: now()->toDateTimeString(),
                ));
            }

            return $log;
        } catch (\Exception $e) {
            Log::error('FAILED to create ForwardLog: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function recipientUserIdsForCompany(int $companyId): array
    {
        return User::query()
            ->where(function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->orWhere('role', 'super_admin');
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Extract media file_id, dimensions, duration, etc. from a Telegram message.
     */
    protected function extractMediaData($message, string $messageType): array
    {
        $data = [
            'media_file_id' => null,
            'media_file_unique_id' => null,
            'media_mime_type' => null,
            'media_file_name' => null,
            'media_file_size' => null,
            'media_width' => null,
            'media_height' => null,
            'media_duration' => null,
            'media_thumbnail_file_id' => null,
        ];

        try {
            switch ($messageType) {
                case 'photo':
                    $photos = $message->getPhoto();
                    if ($photos && count($photos) > 0) {
                        // Get the largest photo
                        $photo = is_array($photos) ? end($photos) : $photos->last();
                        $photoArr = is_array($photo) ? $photo : $photo->toArray();
                        $data['media_file_id'] = $photoArr['file_id'] ?? null;
                        $data['media_file_unique_id'] = $photoArr['file_unique_id'] ?? null;
                        $data['media_file_size'] = $photoArr['file_size'] ?? null;
                        $data['media_width'] = $photoArr['width'] ?? null;
                        $data['media_height'] = $photoArr['height'] ?? null;
                        $data['media_mime_type'] = 'image/jpeg';
                        // Thumbnail = smallest photo
                        $thumb = is_array($photos) ? reset($photos) : $photos->first();
                        $thumbArr = is_array($thumb) ? $thumb : $thumb->toArray();
                        if (($thumbArr['file_id'] ?? null) !== $data['media_file_id']) {
                            $data['media_thumbnail_file_id'] = $thumbArr['file_id'] ?? null;
                        }
                    }
                    break;

                case 'video':
                    $video = $message->getVideo();
                    if ($video) {
                        $v = is_array($video) ? $video : $video->toArray();
                        $data['media_file_id'] = $v['file_id'] ?? null;
                        $data['media_file_unique_id'] = $v['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $v['mime_type'] ?? 'video/mp4';
                        $data['media_file_name'] = $v['file_name'] ?? null;
                        $data['media_file_size'] = $v['file_size'] ?? null;
                        $data['media_width'] = $v['width'] ?? null;
                        $data['media_height'] = $v['height'] ?? null;
                        $data['media_duration'] = $v['duration'] ?? null;
                        $data['media_thumbnail_file_id'] = $v['thumbnail']['file_id'] ?? ($v['thumb']['file_id'] ?? null);
                    }
                    break;

                case 'animation':
                    $anim = $message->getAnimation();
                    if ($anim) {
                        $a = is_array($anim) ? $anim : $anim->toArray();
                        $data['media_file_id'] = $a['file_id'] ?? null;
                        $data['media_file_unique_id'] = $a['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $a['mime_type'] ?? 'video/mp4';
                        $data['media_file_name'] = $a['file_name'] ?? null;
                        $data['media_file_size'] = $a['file_size'] ?? null;
                        $data['media_width'] = $a['width'] ?? null;
                        $data['media_height'] = $a['height'] ?? null;
                        $data['media_duration'] = $a['duration'] ?? null;
                        $data['media_thumbnail_file_id'] = $a['thumbnail']['file_id'] ?? ($a['thumb']['file_id'] ?? null);
                    }
                    break;

                case 'document':
                    $doc = $message->getDocument();
                    if ($doc) {
                        $d = is_array($doc) ? $doc : $doc->toArray();
                        $data['media_file_id'] = $d['file_id'] ?? null;
                        $data['media_file_unique_id'] = $d['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $d['mime_type'] ?? null;
                        $data['media_file_name'] = $d['file_name'] ?? null;
                        $data['media_file_size'] = $d['file_size'] ?? null;
                        $data['media_thumbnail_file_id'] = $d['thumbnail']['file_id'] ?? ($d['thumb']['file_id'] ?? null);
                    }
                    break;

                case 'audio':
                    $audio = $message->getAudio();
                    if ($audio) {
                        $au = is_array($audio) ? $audio : $audio->toArray();
                        $data['media_file_id'] = $au['file_id'] ?? null;
                        $data['media_file_unique_id'] = $au['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $au['mime_type'] ?? null;
                        $data['media_file_name'] = $au['file_name'] ?? null;
                        $data['media_file_size'] = $au['file_size'] ?? null;
                        $data['media_duration'] = $au['duration'] ?? null;
                        $data['media_thumbnail_file_id'] = $au['thumbnail']['file_id'] ?? ($au['thumb']['file_id'] ?? null);
                    }
                    break;

                case 'voice':
                    $voice = $message->getVoice();
                    if ($voice) {
                        $vo = is_array($voice) ? $voice : $voice->toArray();
                        $data['media_file_id'] = $vo['file_id'] ?? null;
                        $data['media_file_unique_id'] = $vo['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $vo['mime_type'] ?? 'audio/ogg';
                        $data['media_file_size'] = $vo['file_size'] ?? null;
                        $data['media_duration'] = $vo['duration'] ?? null;
                    }
                    break;

                case 'video_note':
                    $vn = $message->getVideoNote();
                    if ($vn) {
                        $vnArr = is_array($vn) ? $vn : $vn->toArray();
                        $data['media_file_id'] = $vnArr['file_id'] ?? null;
                        $data['media_file_unique_id'] = $vnArr['file_unique_id'] ?? null;
                        $data['media_mime_type'] = 'video/mp4';
                        $data['media_file_size'] = $vnArr['file_size'] ?? null;
                        $data['media_duration'] = $vnArr['duration'] ?? null;
                        $data['media_width'] = $vnArr['length'] ?? null;
                        $data['media_height'] = $vnArr['length'] ?? null;
                        $data['media_thumbnail_file_id'] = $vnArr['thumbnail']['file_id'] ?? ($vnArr['thumb']['file_id'] ?? null);
                    }
                    break;

                case 'sticker':
                    $sticker = $message->getSticker();
                    if ($sticker) {
                        $s = is_array($sticker) ? $sticker : $sticker->toArray();
                        $data['media_file_id'] = $s['file_id'] ?? null;
                        $data['media_file_unique_id'] = $s['file_unique_id'] ?? null;
                        $data['media_mime_type'] = $s['is_animated'] ?? false ? 'application/x-tgsticker' : ($s['is_video'] ?? false ? 'video/webm' : 'image/webp');
                        $data['media_file_size'] = $s['file_size'] ?? null;
                        $data['media_width'] = $s['width'] ?? null;
                        $data['media_height'] = $s['height'] ?? null;
                        $data['media_thumbnail_file_id'] = $s['thumbnail']['file_id'] ?? ($s['thumb']['file_id'] ?? null);
                    }
                    break;
            }
        } catch (\Exception $e) {
            Log::warning('Failed to extract media data: ' . $e->getMessage());
        }

        return $data;
    }

    protected function getMessageType($message)
    {
        if ($message->getPhoto()) return 'photo';
        if ($message->getVideo()) return 'video';
        if ($message->getDocument()) return 'document';
        if ($message->getAudio()) return 'audio';
        if ($message->getVoice()) return 'voice';
        if ($message->getVideoNote()) return 'video_note';
        if ($message->getAnimation()) return 'animation';
        if ($message->getSticker()) return 'sticker';
        if ($message->getLocation()) return 'location';
        if ($message->getContact()) return 'contact';
        return 'text';
    }
}