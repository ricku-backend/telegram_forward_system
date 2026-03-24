<?php

namespace App\Jobs;

use App\Models\ScheduledForward;
use App\Models\TelegramGroup;
use App\Models\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Telegram\Bot\Api;
use Telegram\Bot\FileUpload\InputFile;

class ProcessScheduledForward implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    protected $scheduledForward;

    public function __construct(ScheduledForward $scheduledForward)
    {
        $this->scheduledForward = $scheduledForward;
    }

    public function handle(): void
    {
        try {
            $scheduled = $this->scheduledForward->fresh();

            // Skip if already sent
            if ($scheduled->is_sent) {
                return;
            }

            $bot = $scheduled->telegramBot;

            if (!$bot || !$bot->is_active) {
                Log::warning("Bot not active for scheduled forward #{$scheduled->id}");
                return;
            }

            $telegram = new Api($bot->bot_token);
            $targetGroups = TelegramGroup::whereIn('id', $scheduled->target_group_ids ?? [])
                ->where('is_active', true)
                ->get();

            $targetChannels = Channel::whereIn('id', $scheduled->target_channel_ids ?? [])
                ->where('is_active', true)
                ->get();

            $sentTo = [];
            $mediaInput = null;
            $fileIdForReuse = null;

            // Prepare media file once (for the first send)
            if ($scheduled->message_type !== 'text' && !$scheduled->media_file_id) {
                $mediaInput = $this->prepareMediaInput($scheduled);
                if (!$mediaInput && $scheduled->message_type !== 'text') {
                    Log::error("Media file not found for scheduled forward #{$scheduled->id}");
                    // Fall back to text if media is missing
                    $scheduled->message_type = 'text';
                }
            }

            foreach ($targetGroups as $group) {
                try {
                    $params = [
                        'chat_id' => $group->group_chat_id,
                    ];

                    // Add thread_id for topic groups
                    if ($group->message_thread_id) {
                        $params['message_thread_id'] = (int) $group->message_thread_id;
                    }

                    $result = $this->sendByType($telegram, $scheduled, $params, $mediaInput, $fileIdForReuse);

                    // After first successful send, grab file_id for reuse (avoids re-uploading)
                    if ($result && !$fileIdForReuse) {
                        $fileIdForReuse = $this->extractFileIdFromResult($result, $scheduled->message_type);
                    }

                    $sentTo[] = $group->group_chat_id;

                    Log::info("Sent scheduled message to {$group->group_name}" .
                        ($group->message_thread_id ? " → {$group->topic_name}" : ''));

                } catch (\Exception $e) {
                    Log::error("Failed to send scheduled message to group {$group->group_name}: " . $e->getMessage());
                }
            }

            foreach ($targetChannels as $channel) {
                try {
                    $params = [
                        'chat_id' => $channel->channel_id,
                    ];

                    $result = $this->sendByType($telegram, $scheduled, $params, $mediaInput, $fileIdForReuse);

                    if ($result && !$fileIdForReuse) {
                        $fileIdForReuse = $this->extractFileIdFromResult($result, $scheduled->message_type);
                    }

                    $sentTo[] = $channel->channel_id;
                    Log::info("Sent scheduled message to channel {$channel->channel_name}");
                } catch (\Exception $e) {
                    Log::error("Failed to send scheduled message to channel {$channel->channel_name}: " . $e->getMessage());
                }
            }

            // Store the Telegram file_id for potential future use
            $updateData = [
                'is_sent' => true,
                'sent_at' => now(),
            ];

            if ($fileIdForReuse) {
                $updateData['media_file_id'] = $fileIdForReuse;
            }

            $scheduled->update($updateData);

            // Clean up local media file after successful send
            if ($scheduled->media_local_path && Storage::disk('public')->exists($scheduled->media_local_path)) {
                Storage::disk('public')->delete($scheduled->media_local_path);
                $scheduled->update(['media_local_path' => null]);
            }

            Log::info("Scheduled forward #{$scheduled->id} sent to " . count($sentTo) . " target chats");

        } catch (\Exception $e) {
            Log::error("Scheduled forward processing failed: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send message based on type.
     */
    protected function sendByType(Api $telegram, ScheduledForward $scheduled, array $params, $mediaInput, ?string $fileIdForReuse)
    {
        $caption = $scheduled->message_content ?: null;

        switch ($scheduled->message_type) {
            case 'photo':
                $params['photo'] = $fileIdForReuse ?? $mediaInput ?? $scheduled->media_file_id;
                if ($caption) $params['caption'] = $caption;
                return $telegram->sendPhoto($params);

            case 'video':
                $params['video'] = $fileIdForReuse ?? $mediaInput ?? $scheduled->media_file_id;
                if ($caption) $params['caption'] = $caption;
                return $telegram->sendVideo($params);

            case 'document':
                $params['document'] = $fileIdForReuse ?? $mediaInput ?? $scheduled->media_file_id;
                if ($caption) $params['caption'] = $caption;
                return $telegram->sendDocument($params);

            case 'audio':
                $params['audio'] = $fileIdForReuse ?? $mediaInput ?? $scheduled->media_file_id;
                if ($caption) $params['caption'] = $caption;
                return $telegram->sendAudio($params);

            case 'animation':
                $params['animation'] = $fileIdForReuse ?? $mediaInput ?? $scheduled->media_file_id;
                if ($caption) $params['caption'] = $caption;
                return $telegram->sendAnimation($params);

            case 'text':
            default:
                $params['text'] = $scheduled->message_content;
                return $telegram->sendMessage($params);
        }
    }

    /**
     * Prepare InputFile from local storage.
     */
    protected function prepareMediaInput(ScheduledForward $scheduled): ?InputFile
    {
        if (!$scheduled->media_local_path) return null;

        $fullPath = Storage::disk('public')->path($scheduled->media_local_path);

        if (!file_exists($fullPath)) return null;

        return InputFile::create($fullPath, $scheduled->media_file_name ?? basename($fullPath));
    }

    /**
     * Extract file_id from Telegram API response.
     */
    protected function extractFileIdFromResult($result, string $messageType): ?string
    {
        try {
            $message = is_object($result) ? $result : null;
            if (!$message) return null;

            switch ($messageType) {
                case 'photo':
                    $photos = $message->getPhoto();
                    if ($photos && count($photos) > 0) {
                        $last = is_array($photos) ? end($photos) : $photos->last();
                        $arr = is_array($last) ? $last : $last->toArray();
                        return $arr['file_id'] ?? null;
                    }
                    break;
                case 'video':
                    $v = $message->getVideo();
                    if ($v) {
                        $arr = is_array($v) ? $v : $v->toArray();
                        return $arr['file_id'] ?? null;
                    }
                    break;
                case 'document':
                    $d = $message->getDocument();
                    if ($d) {
                        $arr = is_array($d) ? $d : $d->toArray();
                        return $arr['file_id'] ?? null;
                    }
                    break;
                case 'audio':
                    $a = $message->getAudio();
                    if ($a) {
                        $arr = is_array($a) ? $a : $a->toArray();
                        return $arr['file_id'] ?? null;
                    }
                    break;
                case 'animation':
                    $an = $message->getAnimation();
                    if ($an) {
                        $arr = is_array($an) ? $an : $an->toArray();
                        return $arr['file_id'] ?? null;
                    }
                    break;
            }
        } catch (\Exception $e) {
            Log::warning('Failed to extract file_id from result: ' . $e->getMessage());
        }

        return null;
    }
}