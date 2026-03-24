<?php

namespace App\Services;

use App\Events\ChannelMemberUpdated;
use App\Events\NewAuditLog;
use App\Models\Channel;
use App\Models\ChannelAuditLog;
use App\Models\TelegramBot;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;

class ChannelService
{
    public function handleChannelPost($update): void
    {
        $bot = $update['bot'] ?? null;
        $post = $update['update'] ?? null;

        if (!$bot instanceof TelegramBot || !is_array($post)) {
            return;
        }

        $channel = Channel::where('bot_id', $bot->id)
            ->where('channel_id', (string) data_get($post, 'chat.id'))
            ->first();

        if (!$channel) {
            return;
        }

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $bot->id,
            'event_type' => 'message_received',
            'user_id' => (string) (data_get($post, 'from.id') ?: data_get($post, 'sender_chat.id')),
            'username' => data_get($post, 'from.username') ?: data_get($post, 'chat.username'),
            'first_name' => data_get($post, 'from.first_name') ?: data_get($post, 'author_signature'),
            'last_name' => data_get($post, 'from.last_name'),
            'message_text' => data_get($post, 'text') ?: data_get($post, 'caption'),
            'metadata' => [
                'message_id' => data_get($post, 'message_id'),
                'raw_type' => 'channel_post',
                'chat_title' => data_get($post, 'chat.title'),
            ],
            'occurred_at' => now(),
        ]);

        $this->forwardToTargets($channel, $post);
    }

    public function handleMemberJoin($update, Channel $channel): void
    {
        $before = (int) $channel->member_count;
        $after = $before + 1;
        $joinedAt = now();
        $username = data_get($update, 'new_chat_member.user.username');
        $displayName = trim((string) ((data_get($update, 'new_chat_member.user.first_name') ?? '') . ' ' . (data_get($update, 'new_chat_member.user.last_name') ?? '')));
        $withProfileImage = (bool) settings('channel_welcome_with_profile_image', true);
        $profilePhotoFileId = $withProfileImage ? $this->getUserProfilePhotoFileId($channel, (string) data_get($update, 'new_chat_member.user.id')) : null;
        $welcomeMessage = $this->buildSubscribeMessage($update, $joinedAt, $channel);

        $channel->update(['member_count' => $after]);

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $channel->bot_id,
            'event_type' => 'member_joined',
            'user_id' => (string) data_get($update, 'new_chat_member.user.id'),
            'username' => $username,
            'first_name' => data_get($update, 'new_chat_member.user.first_name'),
            'last_name' => data_get($update, 'new_chat_member.user.last_name'),
            'member_count_before' => $before,
            'member_count_after' => $after,
            'message_text' => $welcomeMessage,
            'metadata' => [
                'old_status' => data_get($update, 'old_chat_member.status'),
                'new_status' => data_get($update, 'new_chat_member.status'),
                'joined_at' => $joinedAt->toIso8601String(),
                'display_name' => $displayName,
                'profile_photo_file_id' => $profilePhotoFileId,
                'profile_image_enabled' => $withProfileImage,
                'welcome_message' => $welcomeMessage,
            ],
            'occurred_at' => $joinedAt,
        ]);

        $this->broadcastChannelMemberUpdate($channel, $after, 'joined', $before);

        $this->sendSubscribeNotification($channel, $welcomeMessage, $profilePhotoFileId);
    }

    public function handleMemberLeave($update, Channel $channel): void
    {
        $before = (int) $channel->member_count;
        $after = max(0, $before - 1);
        $channel->update(['member_count' => $after]);

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $channel->bot_id,
            'event_type' => 'member_left',
            'user_id' => (string) data_get($update, 'old_chat_member.user.id'),
            'username' => data_get($update, 'old_chat_member.user.username'),
            'first_name' => data_get($update, 'old_chat_member.user.first_name'),
            'last_name' => data_get($update, 'old_chat_member.user.last_name'),
            'member_count_before' => $before,
            'member_count_after' => $after,
            'metadata' => [
                'old_status' => data_get($update, 'old_chat_member.status'),
                'new_status' => data_get($update, 'new_chat_member.status'),
            ],
            'occurred_at' => now(),
        ]);

        $this->broadcastChannelMemberUpdate($channel, $after, 'left', $before);
    }

    public function forwardToTargets(Channel $channel, $message): void
    {
        // No explicit channel target mapping exists yet; only forward when configured.
        $configuredTargets = config('telegram.channels.forward_targets', []);
        if (empty($configuredTargets) || !is_array($configuredTargets)) {
            return;
        }

        try {
            $bot = $channel->bot;
            if (!$bot) {
                return;
            }

            $telegram = new Api($bot->bot_token);
            $fromMessageId = data_get($message, 'message_id');

            foreach ($configuredTargets as $targetChatId) {
                $telegram->forwardMessage([
                    'chat_id' => (string) $targetChatId,
                    'from_chat_id' => $channel->channel_id,
                    'message_id' => $fromMessageId,
                ]);

                ChannelAuditLog::create([
                    'channel_id' => $channel->id,
                    'bot_id' => $channel->bot_id,
                    'event_type' => 'message_forwarded',
                    'message_text' => data_get($message, 'text') ?: data_get($message, 'caption'),
                    'forwarded_to' => (string) $targetChatId,
                    'metadata' => ['raw_type' => 'channel_post'],
                    'occurred_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Channel forward failed: ' . $e->getMessage());
        }
    }

    public function fetchChannelInfo(string $botToken, string $channelId): array
    {
        $response = Http::timeout(10)->get("https://api.telegram.org/bot{$botToken}/getChat", [
            'chat_id' => $channelId,
        ]);

        if (!$response->successful() || !data_get($response->json(), 'ok')) {
            throw new \RuntimeException(data_get($response->json(), 'description', 'Unable to fetch channel info.'));
        }

        return data_get($response->json(), 'result', []);
    }

    public function getMemberCount(string $botToken, string $channelId): int
    {
        $response = Http::timeout(10)->get("https://api.telegram.org/bot{$botToken}/getChatMemberCount", [
            'chat_id' => $channelId,
        ]);

        if (!$response->successful() || !data_get($response->json(), 'ok')) {
            throw new \RuntimeException(data_get($response->json(), 'description', 'Unable to fetch member count.'));
        }

        return (int) data_get($response->json(), 'result', 0);
    }

    public function handleBotMembershipUpdate(array $update, TelegramBot $bot): void
    {
        $chatType = (string) data_get($update, 'chat.type');
        if ($chatType !== 'channel') {
            return;
        }

        $channelId = (string) data_get($update, 'chat.id');
        $status = (string) data_get($update, 'new_chat_member.status');

        $channel = Channel::firstOrNew([
            'bot_id' => $bot->id,
            'channel_id' => $channelId,
        ]);

        if (!$channel->exists) {
            $channel->channel_name = data_get($update, 'chat.title', 'Channel ' . $channelId);
            $channel->channel_username = data_get($update, 'chat.username');
            $channel->member_count = 0;
            $channel->description = data_get($update, 'chat.description');
        }

        $channel->is_active = in_array($status, ['member', 'administrator'], true);
        $channel->webhook_connected = in_array($status, ['member', 'administrator'], true);
        $channel->save();

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $bot->id,
            'event_type' => $channel->webhook_connected ? 'channel_connected' : 'channel_disconnected',
            'metadata' => [
                'old_status' => data_get($update, 'old_chat_member.status'),
                'new_status' => $status,
                'chat_type' => $chatType,
            ],
            'occurred_at' => now(),
        ]);
    }

    public function handleChatMemberUpdate(array $update, TelegramBot $bot): void
    {
        $chatType = (string) data_get($update, 'chat.type');
        if ($chatType !== 'channel') {
            return;
        }

        $channel = Channel::where('bot_id', $bot->id)
            ->where('channel_id', (string) data_get($update, 'chat.id'))
            ->first();

        if (!$channel) {
            return;
        }

        $oldStatus = (string) data_get($update, 'old_chat_member.status');
        $newStatus = (string) data_get($update, 'new_chat_member.status');

        $joinedStatuses = ['member', 'administrator'];
        $leftStatuses = ['left', 'kicked'];

        if (in_array($newStatus, $joinedStatuses, true) && in_array($oldStatus, $leftStatuses, true)) {
            $this->handleMemberJoin($update, $channel);
            return;
        }

        if (in_array($newStatus, $leftStatuses, true) && in_array($oldStatus, $joinedStatuses, true)) {
            $this->handleMemberLeave($update, $channel);
            return;
        }

        if ($oldStatus !== $newStatus && $newStatus === 'administrator') {
            ChannelAuditLog::create([
                'channel_id' => $channel->id,
                'bot_id' => $channel->bot_id,
                'event_type' => 'admin_promoted',
                'user_id' => (string) data_get($update, 'new_chat_member.user.id'),
                'username' => data_get($update, 'new_chat_member.user.username'),
                'first_name' => data_get($update, 'new_chat_member.user.first_name'),
                'last_name' => data_get($update, 'new_chat_member.user.last_name'),
                'metadata' => [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
                'occurred_at' => now(),
            ]);
            return;
        }

        if ($oldStatus === 'administrator' && $newStatus !== 'administrator') {
            ChannelAuditLog::create([
                'channel_id' => $channel->id,
                'bot_id' => $channel->bot_id,
                'event_type' => 'admin_demoted',
                'user_id' => (string) data_get($update, 'new_chat_member.user.id'),
                'username' => data_get($update, 'new_chat_member.user.username'),
                'first_name' => data_get($update, 'new_chat_member.user.first_name'),
                'last_name' => data_get($update, 'new_chat_member.user.last_name'),
                'metadata' => [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
                'occurred_at' => now(),
            ]);
        }
    }

    protected function sendSubscribeNotification(Channel $channel, string $welcomeMessage, ?string $profilePhotoFileId = null): void
    {
        try {
            $bot = $channel->bot;
            if (!$bot) {
                return;
            }

            $telegram = new Api($bot->bot_token);

            if ($profilePhotoFileId) {
                $telegram->sendPhoto([
                    'chat_id' => $channel->channel_id,
                    'photo' => $profilePhotoFileId,
                    'caption' => $welcomeMessage,
                ]);
            } else {
                $telegram->sendMessage([
                    'chat_id' => $channel->channel_id,
                    'text' => $welcomeMessage,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to send channel subscribe notification: ' . $e->getMessage(), [
                'channel_id' => $channel->id,
                'bot_id' => $channel->bot_id,
            ]);
        }
    }

    protected function buildSubscribeMessage(array $update, $joinedAt, Channel $channel): string
    {
        $baseMessage = trim((string) settings('channel_welcome_message', config('services.telegram.channel_subscribe_message', 'Welcome to our channel.')));
        $username = data_get($update, 'new_chat_member.user.username');
        $displayName = trim((string) ((data_get($update, 'new_chat_member.user.first_name') ?? '') . ' ' . (data_get($update, 'new_chat_member.user.last_name') ?? '')));
        $joinedAtText = $joinedAt->copy()->timezone(config('app.timezone'))->format('Y-m-d H:i:s');
        $usernameLabel = $username ? ('@' . $username) : ($displayName !== '' ? $displayName : 'Subscriber');

        $message = strtr($baseMessage !== '' ? $baseMessage : 'Welcome to our channel.', [
            '{username}' => $usernameLabel,
            '{display_name}' => $displayName !== '' ? $displayName : $usernameLabel,
            '{join_date}' => $joinedAtText,
            '{channel_name}' => $channel->channel_name,
        ]);

        $includeUsername = (bool) settings('channel_welcome_include_username', true);
        $includeJoinDate = (bool) settings('channel_welcome_include_join_date', true);

        if ($includeUsername && !str_contains($message, 'Username:')) {
            $message .= "\nUsername: " . $usernameLabel;
        }

        if ($includeJoinDate && !str_contains($message, 'Join Date:')) {
            $message .= "\nJoin Date: " . $joinedAtText;
        }

        return trim($message);
    }

    protected function getUserProfilePhotoFileId(Channel $channel, ?string $userId): ?string
    {
        if (!$userId) {
            return null;
        }

        try {
            $bot = $channel->bot;
            if (!$bot) {
                return null;
            }

            $telegram = new Api($bot->bot_token);
            $response = $telegram->getUserProfilePhotos([
                'user_id' => (int) $userId,
                'limit' => 1,
            ]);

            if (is_object($response) && method_exists($response, 'toArray')) {
                $response = $response->toArray();
            }

            $photos = data_get($response, 'photos', []);
            if (!is_array($photos) || empty($photos) || !is_array($photos[0] ?? null)) {
                return null;
            }

            $sizeVariants = $photos[0];
            $largest = end($sizeVariants);

            return is_array($largest) ? (data_get($largest, 'file_id') ?: null) : null;
        } catch (\Throwable $e) {
            Log::info('Could not fetch user profile photo for channel join event: ' . $e->getMessage(), [
                'channel_id' => $channel->id,
                'bot_id' => $channel->bot_id,
                'user_id' => $userId,
            ]);

            return null;
        }
    }

    protected function broadcastChannelMemberUpdate(Channel $channel, int $memberCount, string $changeType, int $beforeCount): void
    {
        $companyId = (int) optional($channel->bot)->company_id;
        if ($companyId <= 0) {
            return;
        }

        $recipientUserIds = User::query()
            ->where(function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->orWhere('role', 'super_admin');
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($recipientUserIds as $recipientUserId) {
            event(new ChannelMemberUpdated(
                userId: $recipientUserId,
                channel_id: (int) $channel->id,
                channel_name: (string) $channel->channel_name,
                member_count: $memberCount,
                change_type: $changeType,
            ));

            event(new NewAuditLog(
                userId: $recipientUserId,
                type: 'channel',
                description: 'Channel ' . $channel->channel_name . ' member count changed (' . $beforeCount . ' -> ' . $memberCount . ')',
                created_at: now()->toDateTimeString(),
            ));
        }
    }
}
