<?php

namespace App\Services;

use App\Models\AiBot;
use App\Models\AiBotDetectedChat;
use App\Models\AiBotGroup;
use App\Models\AiBotKeyword;
use App\Models\AiBotLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AiBotService
{
    protected AiProviderService $aiProvider;

    public function __construct(AiProviderService $aiProvider)
    {
        $this->aiProvider = $aiProvider;
    }

    public function setWebhook(AiBot $bot): array
    {
        $url = route('ai-bot.webhook', ['webhook_token' => $bot->webhook_token]);

        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/setWebhook", [
            'url'             => $url,
            'allowed_updates' => ['message', 'edited_message', 'my_chat_member', 'chat_member', 'callback_query'],
        ]);

        if ($response->successful() && ($response->json('ok') ?? false)) {
            return ['success' => true, 'message' => 'Webhook set successfully'];
        }

        return ['success' => false, 'message' => $response->json('description') ?? 'Unknown error'];
    }

    public function removeWebhook(AiBot $bot): array
    {
        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/removeWebhook");

        return [
            'success' => $response->successful() && ($response->json('ok') ?? false),
            'message' => $response->json('description') ?? 'Done',
        ];
    }

    public function processWebhook(array $data, AiBot $bot): void
    {
        try {
            if (isset($data['my_chat_member'])) {
                $this->handleMyChatMember($data['my_chat_member'], $bot);
                return;
            }

            if (isset($data['callback_query'])) {
                $this->handleCallbackQuery($data['callback_query'], $bot);
                return;
            }

            $message = $data['message'] ?? null;
            if (!$message) return;

            $chat     = $message['chat'] ?? [];
            $from     = $message['from'] ?? [];
            $chatId   = (string) ($chat['id'] ?? '');
            $chatType = $chat['type'] ?? 'unknown';
            $threadId = $message['message_thread_id'] ?? null;
            $isTopicMessage    = $message['is_topic_message'] ?? false;
            $isForum           = $chat['is_forum'] ?? false;
            $forumTopicCreated = $message['forum_topic_created'] ?? null;

            if (in_array($chatType, ['group', 'supergroup'])) {
                $this->autoDetectGroup($chat, $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated);
            }

            if (!empty($from['id'])) {
                $this->autoDetectUser($from, $bot);
            }

            // Get text from message OR caption (for photo/document/voice messages)
            $text = trim($message['text'] ?? $message['caption'] ?? '');

            // Detect attached media (image, PDF, voice, audio)
            $attachedMedia = $this->extractAttachedMedia($message);

            // If no text and no media, skip
            if ($text === '' && !$attachedMedia) return;

            if ($text !== '' && str_starts_with(strtolower($text), '/start')) {
                $this->handleStartCommand($message, $bot, $threadId);
                return;
            }

            if ($text !== '' && str_starts_with(strtolower($text), '/getid')) {
                $this->handleGetIdCommand($message, $bot, $threadId, $isForum);
                return;
            }

            if ($chatType === 'private' && !$bot->respond_in_private) return;
            if (in_array($chatType, ['group', 'supergroup']) && !$bot->respond_in_groups) return;

            $this->processKeywordMatch($text, $message, $bot, $chatId, $chatType, $threadId, $attachedMedia);

        } catch (\Exception $e) {
            Log::error("AiBot webhook error: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }
    }

    /**
     * Extract photo, document, voice, or audio from a Telegram message.
     */
    protected function extractAttachedMedia(array $message): ?array
    {
        // ─── Photo ───
        if (!empty($message['photo'])) {
            $photos  = $message['photo'];
            $largest = end($photos);
            return [
                'type'      => 'photo',
                'file_id'   => $largest['file_id'],
                'mime_type' => 'image/jpeg',
            ];
        }

        // ─── Voice message (recorded in Telegram) ───
        // Telegram voice messages are OGG/Opus format
        if (!empty($message['voice'])) {
            $voice = $message['voice'];
            return [
                'type'      => 'voice',
                'file_id'   => $voice['file_id'],
                'mime_type' => 'audio/ogg',
                'duration'  => $voice['duration'] ?? 0,
            ];
        }

        // ─── Audio file (mp3, m4a, etc sent as audio) ───
        if (!empty($message['audio'])) {
            $audio    = $message['audio'];
            $mimeType = $audio['mime_type'] ?? 'audio/mpeg';

            $supportedAudio = [
                'audio/mpeg',       // mp3
                'audio/mp4',        // m4a
                'audio/ogg',        // ogg
                'audio/wav',        // wav
                'audio/webm',       // webm
                'audio/flac',       // flac
                'audio/x-m4a',      // m4a alternate
            ];

            if (in_array($mimeType, $supportedAudio)) {
                return [
                    'type'      => 'audio',
                    'file_id'   => $audio['file_id'],
                    'mime_type' => $mimeType,
                    'duration'  => $audio['duration'] ?? 0,
                    'title'     => $audio['title'] ?? null,
                ];
            }
        }

        // ─── Document (PDF, image files sent as files) ───
        if (!empty($message['document'])) {
            $doc      = $message['document'];
            $mimeType = $doc['mime_type'] ?? 'application/octet-stream';

            $supported = [
                'image/jpeg', 'image/png', 'image/gif', 'image/webp',
                'application/pdf',
            ];

            if (in_array($mimeType, $supported)) {
                return [
                    'type'      => 'document',
                    'file_id'   => $doc['file_id'],
                    'mime_type' => $mimeType,
                    'file_name' => $doc['file_name'] ?? 'file',
                ];
            }
        }

        return null;
    }

    /**
     * Download a Telegram file and return base64-encoded contents.
     */
    protected function downloadTelegramFile(AiBot $bot, string $fileId): ?array
    {
        try {
            $fileResponse = Http::get("https://api.telegram.org/bot{$bot->bot_token}/getFile", [
                'file_id' => $fileId,
            ]);

            if (!$fileResponse->successful()) {
                Log::warning("AiBot: Failed to get file info", ['file_id' => $fileId]);
                return null;
            }

            $filePath = $fileResponse->json('result.file_path');
            if (!$filePath) return null;

            $fileUrl      = "https://api.telegram.org/file/bot{$bot->bot_token}/{$filePath}";
            $fileContents = @file_get_contents($fileUrl);

            if (!$fileContents) {
                Log::warning("AiBot: Failed to download file", ['url' => $fileUrl]);
                return null;
            }

            // Gemini inline limit is 20MB
            if (strlen($fileContents) > 20 * 1024 * 1024) {
                Log::warning("AiBot: File too large for inline Gemini upload", ['size' => strlen($fileContents)]);
                return null;
            }

            return [
                'data' => base64_encode($fileContents),
                'size' => strlen($fileContents),
            ];
        } catch (\Exception $e) {
            Log::warning("AiBot: Exception downloading file: " . $e->getMessage());
            return null;
        }
    }

    protected function processKeywordMatch(string $text, array $message, AiBot $bot, string $chatId, string $chatType, $threadId, ?array $attachedMedia = null): void
    {
        $from      = $message['from'] ?? [];
        $username  = $from['username'] ?? null;
        $firstName = $from['first_name'] ?? null;
        $userId    = (string) ($from['id'] ?? '');
        $chatTitle = $message['chat']['title'] ?? null;

        $keywords = AiBotKeyword::where('ai_bot_id', $bot->id)
            ->where('is_active', true)
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();

        $matched = null;

        foreach ($keywords as $kw) {
            if ($chatType === 'private' && !$kw->respond_in_private) continue;
            if (in_array($chatType, ['group', 'supergroup']) && !$kw->respond_in_groups) continue;

            if ($kw->matches($text)) {
                $matched = $kw;
                break;
            }

            // ─── FIX: Voice/audio with no text should still trigger AI keyword ───
            if ($attachedMedia
                && in_array($attachedMedia['type'], ['voice', 'audio'])
                && $kw->reply_type === 'ai'
                && $text === '') {
                $matched = $kw;
                break;
            }

            // Also match media-only messages for AI keywords
            if ($attachedMedia && $kw->reply_type === 'ai' && $text === '') {
                $matched = $kw;
                break;
            }
        }

        if ($matched) {
            $matched->increment('hit_count');

            if ($matched->reply_type === 'ai') {
                $this->handleAiReply(
                    $text, $matched, $bot, $chatId, $chatType,
                    $chatTitle, $username, $firstName, $userId, $threadId,
                    $attachedMedia
                );
                return;
            }

            $result = $this->sendKeywordReply($matched, $bot, $chatId, $threadId);

            AiBotLog::create([
                'ai_bot_id'         => $bot->id,
                'keyword_id'        => $matched->id,
                'chat_id'           => $chatId,
                'chat_type'         => $chatType,
                'chat_title'        => $chatTitle,
                'username'          => $username,
                'first_name'        => $firstName,
                'user_id'           => $userId,
                'message_thread_id' => $threadId,
                'incoming_text'     => mb_substr($text, 0, 2000),
                'matched_keyword'   => $matched->keyword,
                'match_type'        => $matched->match_type,
                'action'            => $result['success'] ? 'replied' : 'error',
                'reply_type'        => $matched->reply_type,
                'reply_sent'        => mb_substr($matched->reply_text ?? '[media]', 0, 2000),
                'error_message'     => $result['success'] ? null : $result['message'],
            ]);
        } else {
            if ($bot->default_reply) {
                $this->sendTextMessage($bot, $chatId, $bot->default_reply, $threadId);

                AiBotLog::create([
                    'ai_bot_id'         => $bot->id,
                    'chat_id'           => $chatId,
                    'chat_type'         => $chatType,
                    'chat_title'        => $chatTitle,
                    'username'          => $username,
                    'first_name'        => $firstName,
                    'user_id'           => $userId,
                    'message_thread_id' => $threadId,
                    'incoming_text'     => mb_substr($text, 0, 2000),
                    'action'            => 'default_reply',
                    'reply_type'        => 'text',
                    'reply_sent'        => mb_substr($bot->default_reply, 0, 2000),
                ]);
            } else {
                AiBotLog::create([
                    'ai_bot_id'         => $bot->id,
                    'chat_id'           => $chatId,
                    'chat_type'         => $chatType,
                    'chat_title'        => $chatTitle,
                    'username'          => $username,
                    'first_name'        => $firstName,
                    'user_id'           => $userId,
                    'message_thread_id' => $threadId,
                    'incoming_text'     => mb_substr($text, 0, 2000),
                    'action'            => 'no_match',
                ]);
            }
        }
    }

    /**
     * Handle AI reply — supports text, image, PDF, voice, and audio.
     */
    protected function handleAiReply(
        string $userText,
        AiBotKeyword $keyword,
        AiBot $bot,
        string $chatId,
        string $chatType,
        ?string $chatTitle,
        ?string $username,
        ?string $firstName,
        string $userId,
        $threadId,
        ?array $attachedMedia = null
    ): void {
        if (!$bot->isAiEnabled()) {
            $fallback = $keyword->reply_text ?: "Sorry, AI reply is not configured yet.";
            $this->sendTextMessage($bot, $chatId, $fallback, $threadId);

            AiBotLog::create([
                'ai_bot_id'         => $bot->id,
                'keyword_id'        => $keyword->id,
                'chat_id'           => $chatId,
                'chat_type'         => $chatType,
                'chat_title'        => $chatTitle,
                'username'          => $username,
                'first_name'        => $firstName,
                'user_id'           => $userId,
                'message_thread_id' => $threadId,
                'incoming_text'     => mb_substr($userText, 0, 2000),
                'matched_keyword'   => $keyword->keyword,
                'match_type'        => $keyword->match_type,
                'action'            => 'ai_error',
                'reply_type'        => 'ai',
                'error_message'     => 'AI provider not configured',
            ]);
            return;
        }

        // Per-user cooldown
        $cooldownKey = "aibot_{$bot->id}_user_{$userId}_cooldown";
        if (\Illuminate\Support\Facades\Cache::has($cooldownKey)) {
            Log::info('AiBot: user cooldown active', ['bot_id' => $bot->id, 'user_id' => $userId]);
            $this->sendTextMessage($bot, $chatId, "⏳ Please wait a moment before sending another message.", $threadId);
            return;
        }
        \Illuminate\Support\Facades\Cache::put($cooldownKey, true, now()->addSeconds(5));

        // Typing indicator
        Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendChatAction", [
            'chat_id' => $chatId,
            'action'  => 'typing',
        ]);

        // ─── Handle media download ───
        $mediaData = null;

        if ($attachedMedia) {
            $mediaType = $attachedMedia['type'];

            // ─── Voice/Audio — only Gemini supports inline audio ───
            if (in_array($mediaType, ['voice', 'audio'])) {
                if ($bot->ai_provider === 'gemini') {
                    $downloaded = $this->downloadTelegramFile($bot, $attachedMedia['file_id']);
                    if ($downloaded) {
                        $mediaData = [
                            'mime_type' => $attachedMedia['mime_type'],
                            'data'      => $downloaded['data'],
                        ];
                        Log::info("AiBot: Voice/audio downloaded for Gemini", [
                            'bot_id'    => $bot->id,
                            'type'      => $mediaType,
                            'mime_type' => $attachedMedia['mime_type'],
                            'duration'  => $attachedMedia['duration'] ?? 0,
                            'size'      => $downloaded['size'],
                        ]);
                    } else {
                        $this->sendTextMessage($bot, $chatId, "⚠️ I couldn't process your voice message. Please try again.", $threadId);
                        return;
                    }
                } else {
                    // OpenAI does not support inline audio
                    $this->sendTextMessage($bot, $chatId, "⚠️ Voice messages are only supported with Google Gemini. Please switch your AI provider to Gemini.", $threadId);
                    return;
                }
            }

            // ─── Image ───
            elseif ($mediaType === 'photo') {
                if ($bot->ai_provider === 'gemini') {
                    $downloaded = $this->downloadTelegramFile($bot, $attachedMedia['file_id']);
                    if ($downloaded) {
                        $mediaData = [
                            'mime_type' => $attachedMedia['mime_type'],
                            'data'      => $downloaded['data'],
                        ];
                    } else {
                        $this->sendTextMessage($bot, $chatId, "⚠️ I couldn't read that image. Please try again.", $threadId);
                        return;
                    }
                } elseif ($bot->ai_provider === 'openai') {
                    $downloaded = $this->downloadTelegramFile($bot, $attachedMedia['file_id']);
                    if ($downloaded) {
                        $mediaData = [
                            'mime_type' => $attachedMedia['mime_type'],
                            'data'      => $downloaded['data'],
                        ];
                    }
                }
            }

            // ─── Document (PDF/image file) ───
            elseif ($mediaType === 'document') {
                if ($bot->ai_provider === 'gemini') {
                    $downloaded = $this->downloadTelegramFile($bot, $attachedMedia['file_id']);
                    if ($downloaded) {
                        $mediaData = [
                            'mime_type' => $attachedMedia['mime_type'],
                            'data'      => $downloaded['data'],
                        ];
                        Log::info("AiBot: Document downloaded for AI vision", [
                            'bot_id'    => $bot->id,
                            'type'      => $mediaType,
                            'mime_type' => $attachedMedia['mime_type'],
                            'size'      => $downloaded['size'],
                        ]);
                    } else {
                        $this->sendTextMessage($bot, $chatId, "⚠️ I couldn't read that file. Please try again.", $threadId);
                        return;
                    }
                } elseif ($bot->ai_provider === 'openai') {
                    if (str_starts_with($attachedMedia['mime_type'], 'image/')) {
                        $downloaded = $this->downloadTelegramFile($bot, $attachedMedia['file_id']);
                        if ($downloaded) {
                            $mediaData = [
                                'mime_type' => $attachedMedia['mime_type'],
                                'data'      => $downloaded['data'],
                            ];
                        }
                    } else {
                        $this->sendTextMessage($bot, $chatId, "⚠️ OpenAI only supports image files, not PDFs.", $threadId);
                        return;
                    }
                }
            }
        }

        // Default prompt if no text provided
        $promptText = $userText;
        if ($promptText === '' && $mediaData) {
            $mediaType  = $attachedMedia['type'] ?? 'file';
            $promptText = match ($mediaType) {
                'voice' => 'Please transcribe this voice message and respond to what was said.',
                'audio' => 'Please transcribe this audio and respond to what was said.',
                'photo' => 'Please describe or analyze this image.',
                default => 'Please describe or analyze this file.',
            };
        }

        // Boost max_tokens for media
        $originalMaxTokens = $bot->ai_max_tokens;
        if ($mediaData) {
            $bot->ai_max_tokens = max((int) ($bot->ai_max_tokens ?? 1000), 2000);
        }

        $result = $this->aiProvider->generateReply($bot, $promptText, $keyword->ai_instruction_override, $mediaData);

        // Restore
        if ($mediaData) {
            $bot->ai_max_tokens = $originalMaxTokens;
        }

        if ($result['success'] && $result['reply']) {
            $this->sendTextMessage($bot, $chatId, $result['reply'], $threadId);

            if ($result['tokens_used'] > 0) {
                $bot->increment('ai_total_tokens_used', $result['tokens_used']);
            }

            AiBotLog::create([
                'ai_bot_id'         => $bot->id,
                'keyword_id'        => $keyword->id,
                'chat_id'           => $chatId,
                'chat_type'         => $chatType,
                'chat_title'        => $chatTitle,
                'username'          => $username,
                'first_name'        => $firstName,
                'user_id'           => $userId,
                'message_thread_id' => $threadId,
                'incoming_text'     => mb_substr($userText ?: '[voice/media]', 0, 2000),
                'matched_keyword'   => $keyword->keyword,
                'match_type'        => $keyword->match_type,
                'action'            => 'ai_replied',
                'reply_type'        => 'ai',
                'reply_sent'        => mb_substr($result['reply'], 0, 2000),
                'ai_provider'       => $bot->ai_provider,
                'ai_model'          => $bot->ai_model,
                'ai_tokens_used'    => $result['tokens_used'],
            ]);
        } else {
            $fallback = $keyword->reply_text ?: "⏳ Sorry, I couldn't process that right now. Please try again.";
            $this->sendTextMessage($bot, $chatId, $fallback, $threadId);

            AiBotLog::create([
                'ai_bot_id'         => $bot->id,
                'keyword_id'        => $keyword->id,
                'chat_id'           => $chatId,
                'chat_type'         => $chatType,
                'chat_title'        => $chatTitle,
                'username'          => $username,
                'first_name'        => $firstName,
                'user_id'           => $userId,
                'message_thread_id' => $threadId,
                'incoming_text'     => mb_substr($userText ?: '[voice/media]', 0, 2000),
                'matched_keyword'   => $keyword->keyword,
                'match_type'        => $keyword->match_type,
                'action'            => 'ai_error',
                'reply_type'        => 'ai',
                'error_message'     => $result['error'],
                'ai_provider'       => $bot->ai_provider,
                'ai_model'          => $bot->ai_model,
                'ai_tokens_used'    => $result['tokens_used'],
            ]);
        }
    }

    protected function sendKeywordReply(AiBotKeyword $keyword, AiBot $bot, string $chatId, $threadId): array
    {
        $keyboard = $this->buildKeywordButtons($keyword);

        try {
            switch ($keyword->reply_type) {
                case 'image':
                    return $this->sendMedia($bot, $chatId, $keyword, 'sendPhoto', 'photo', $threadId, $keyboard);
                case 'video':
                    return $this->sendMedia($bot, $chatId, $keyword, 'sendVideo', 'video', $threadId, $keyboard);
                case 'audio':
                    return $this->sendMedia($bot, $chatId, $keyword, 'sendAudio', 'audio', $threadId, $keyboard);
                case 'file':
                    return $this->sendMedia($bot, $chatId, $keyword, 'sendDocument', 'document', $threadId, $keyboard);
                default:
                    return $this->sendTextReply($bot, $chatId, $keyword->reply_text ?? '', $threadId, $keyboard);
            }
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    protected function sendTextReply(AiBot $bot, string $chatId, string $text, $threadId, ?array $keyboard): array
    {
        $params = [
            'chat_id'    => $chatId,
            'text'       => $text,
            'parse_mode' => 'Markdown',
        ];

        if ($threadId) $params['message_thread_id'] = (int) $threadId;
        if ($keyboard) $params['reply_markup'] = json_encode($keyboard);

        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
        $ok = $response->successful() && ($response->json('ok') ?? false);

        return ['success' => $ok, 'message' => $ok ? 'Sent' : ($response->json('description') ?? 'Unknown')];
    }

    protected function sendMedia(AiBot $bot, string $chatId, AiBotKeyword $keyword, string $method, string $field, $threadId, ?array $keyboard): array
    {
        if (!$keyword->reply_media_path || !Storage::disk('public')->exists($keyword->reply_media_path)) {
            if ($keyword->reply_text) {
                return $this->sendTextReply($bot, $chatId, $keyword->reply_text, $threadId, $keyboard);
            }
            return ['success' => false, 'message' => 'Media file not found'];
        }

        $filePath = Storage::disk('public')->path($keyword->reply_media_path);
        $params   = ['chat_id' => $chatId];

        if ($keyword->reply_text) {
            $params['caption']    = $keyword->reply_text;
            $params['parse_mode'] = 'Markdown';
        }

        if ($threadId) $params['message_thread_id'] = (int) $threadId;
        if ($keyboard) $params['reply_markup'] = json_encode($keyboard);

        $response = Http::attach(
            $field,
            file_get_contents($filePath),
            $keyword->reply_media_original_name ?? basename($filePath)
        )->post("https://api.telegram.org/bot{$bot->bot_token}/{$method}", $params);

        $ok = $response->successful() && ($response->json('ok') ?? false);

        return ['success' => $ok, 'message' => $ok ? 'Sent' : ($response->json('description') ?? 'Unknown')];
    }

    /**
     * Send text message — auto-splits over 4096 chars, sanitizes Markdown.
     */
    protected function sendTextMessage(AiBot $bot, string $chatId, string $text, $threadId): array
    {
        $text      = $this->sanitizeForTelegram($text);
        $maxLength = 4000;
        $chunks    = [];

        if (mb_strlen($text) <= $maxLength) {
            $chunks[] = $text;
        } else {
            $paragraphs = explode("\n\n", $text);
            $current    = '';

            foreach ($paragraphs as $paragraph) {
                if (mb_strlen($current) + mb_strlen($paragraph) + 2 <= $maxLength) {
                    $current .= ($current ? "\n\n" : '') . $paragraph;
                } else {
                    if ($current) $chunks[] = $current;
                    if (mb_strlen($paragraph) > $maxLength) {
                        $subChunks = mb_str_split($paragraph, $maxLength);
                        foreach ($subChunks as $i => $sub) {
                            if ($i === count($subChunks) - 1) {
                                $current = $sub;
                            } else {
                                $chunks[] = $sub;
                            }
                        }
                    } else {
                        $current = $paragraph;
                    }
                }
            }
            if ($current) $chunks[] = $current;
        }

        $lastResult = ['success' => false, 'message' => 'No content'];

        foreach ($chunks as $chunk) {
            $params = [
                'chat_id'    => $chatId,
                'text'       => $chunk,
                'parse_mode' => 'Markdown',
            ];

            if ($threadId) $params['message_thread_id'] = (int) $threadId;

            $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);

            if (!$response->successful()) {
                $errorDesc = strtolower($response->json('description') ?? '');
                if (str_contains($errorDesc, 'parse')
                    || str_contains($errorDesc, 'bad request')
                    || str_contains($errorDesc, "can't parse")) {
                    Log::warning("AiBot: Markdown failed, retrying plain text", ['error' => $errorDesc]);
                    unset($params['parse_mode']);
                    $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
                }
            }

            $ok         = $response->successful() && ($response->json('ok') ?? false);
            $lastResult = ['success' => $ok, 'message' => $ok ? 'Sent' : ($response->json('description') ?? 'Unknown')];
        }

        return $lastResult;
    }

    /**
     * Sanitize AI-generated text for Telegram Markdown v1.
     */
    protected function sanitizeForTelegram(string $text): string
    {
        // Convert **bold** → *bold*
        $text = preg_replace('/\*\*(.+?)\*\*/s', '*$1*', $text);

        // Convert "* bullet" → "• bullet"
        $text = preg_replace('/^\* /m', '• ', $text);
        $text = preg_replace('/^  \* /m', '  • ', $text);
        $text = preg_replace('/^    \* /m', '    • ', $text);

        // Remove markdown headers
        $text = preg_replace('/^#{1,6}\s+/m', '', $text);

        // Remove horizontal rules
        $text = preg_replace('/^[-*_]{3,}$/m', '', $text);

        // Clean excessive blank lines
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }

    protected function buildKeywordButtons(AiBotKeyword $keyword): ?array
    {
        $buttons = $keyword->buttons;
        if (!$buttons || !is_array($buttons) || empty($buttons)) return null;

        $rows       = [];
        $currentRow = [];

        foreach ($buttons as $i => $btn) {
            $text       = $btn['text'] ?? 'Button';
            $actionType = $btn['action_type'] ?? 'callback';

            if ($actionType === 'url' && !empty($btn['action_value'])) {
                $currentRow[] = ['text' => $text, 'url' => $btn['action_value']];
            } else {
                $currentRow[] = ['text' => $text, 'callback_data' => "aikw_{$keyword->id}_btn_{$i}"];
            }

            if (count($currentRow) >= 3) {
                $rows[]     = $currentRow;
                $currentRow = [];
            }
        }

        if (!empty($currentRow)) $rows[] = $currentRow;

        return !empty($rows) ? ['inline_keyboard' => $rows] : null;
    }

    protected function handleCallbackQuery(array $callback, AiBot $bot): void
    {
        $data       = $callback['data'] ?? '';
        $callbackId = $callback['id'] ?? '';
        $from       = $callback['from'] ?? [];
        $message    = $callback['message'] ?? [];
        $chatId     = (string) ($message['chat']['id'] ?? '');
        $chatType   = $message['chat']['type'] ?? 'private';
        $chatTitle  = $message['chat']['title'] ?? null;
        $threadId   = $message['message_thread_id'] ?? null;
        $username   = $from['username'] ?? null;
        $firstName  = $from['first_name'] ?? null;
        $userId     = (string) ($from['id'] ?? '');

        if (!empty($from['id'])) {
            $this->autoDetectUser($from, $bot);
        }

        if (preg_match('/^aikw_(\d+)_btn_(\d+)$/', $data, $matches)) {
            $keywordId = (int) $matches[1];
            $buttonIdx = (int) $matches[2];
            $keyword   = AiBotKeyword::find($keywordId);

            if ($keyword && $keyword->ai_bot_id === $bot->id) {
                $buttons = $keyword->buttons ?? [];
                $btn     = $buttons[$buttonIdx] ?? null;

                if ($btn) {
                    $btnText        = $btn['text'] ?? 'Button';
                    $replyType      = $btn['reply_type'] ?? 'text';
                    $replyText      = $btn['reply_text'] ?? null;
                    $replyMedia     = $btn['reply_media_path'] ?? null;
                    $replyMediaName = $btn['reply_media_original_name'] ?? null;

                    Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                        'callback_query_id' => $callbackId,
                        'text'              => $btnText,
                    ]);

                    if ($replyType !== 'text' && $replyMedia && Storage::disk('public')->exists($replyMedia)) {
                        $filePath  = Storage::disk('public')->path($replyMedia);
                        $methodMap = [
                            'image' => ['sendPhoto', 'photo'],
                            'video' => ['sendVideo', 'video'],
                            'audio' => ['sendAudio', 'audio'],
                            'file'  => ['sendDocument', 'document'],
                        ];
                        $m      = $methodMap[$replyType] ?? ['sendDocument', 'document'];
                        $params = ['chat_id' => $chatId];

                        if ($replyText) {
                            $params['caption']    = $replyText;
                            $params['parse_mode'] = 'Markdown';
                        }
                        if ($threadId) $params['message_thread_id'] = (int) $threadId;

                        Http::attach(
                            $m[1],
                            file_get_contents($filePath),
                            $replyMediaName ?? basename($filePath)
                        )->post("https://api.telegram.org/bot{$bot->bot_token}/{$m[0]}", $params);
                    } elseif ($replyText) {
                        $this->sendTextMessage($bot, $chatId, $replyText, $threadId);
                    }

                    AiBotLog::create([
                        'ai_bot_id'         => $bot->id,
                        'keyword_id'        => $keyword->id,
                        'chat_id'           => $chatId,
                        'chat_type'         => $chatType,
                        'chat_title'        => $chatTitle,
                        'username'          => $username,
                        'first_name'        => $firstName,
                        'user_id'           => $userId,
                        'message_thread_id' => $threadId,
                        'action'            => 'button_clicked',
                        'button_clicked'    => $btnText,
                        'reply_type'        => $replyType,
                        'reply_sent'        => mb_substr($replyText ?? '[media]', 0, 2000),
                    ]);
                    return;
                }
            }

            Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                'callback_query_id' => $callbackId,
                'text'              => '❌ Action not found',
            ]);
        }
    }

    protected function handleStartCommand(array $message, AiBot $bot, $threadId): void
    {
        $chat       = $message['chat'] ?? [];
        $from       = $message['from'] ?? [];
        $chatId     = (string) ($chat['id'] ?? '');
        $welcomeMsg = $bot->welcome_message ?: "👋 *Welcome!*\n\nI'm *{$bot->name}*. Send me a message and I'll do my best to help you!";

        $this->sendTextMessage($bot, $chatId, $welcomeMsg, $threadId);

        AiBotLog::create([
            'ai_bot_id'         => $bot->id,
            'chat_id'           => $chatId,
            'chat_type'         => $chat['type'] ?? 'private',
            'chat_title'        => $chat['title'] ?? null,
            'username'          => $from['username'] ?? null,
            'first_name'        => $from['first_name'] ?? null,
            'user_id'           => (string) ($from['id'] ?? ''),
            'message_thread_id' => $threadId,
            'incoming_text'     => '/start',
            'action'            => 'start',
            'reply_type'        => 'text',
            'reply_sent'        => mb_substr($welcomeMsg, 0, 2000),
        ]);
    }

    protected function handleGetIdCommand(array $message, AiBot $bot, $threadId, $isForum): void
    {
        $chat  = $message['chat'] ?? [];
        $from  = $message['from'] ?? [];
        $info  = "📋 *AI Bot — ID Info*\n\n";
        $info .= "👤 *Your User ID:* `{$from['id']}`\n";

        if (!empty($from['username'])) {
            $info .= "👤 *Username:* @{$from['username']}\n";
        }

        $info .= "💬 *Chat ID:* `{$chat['id']}`\n";
        $info .= "📝 *Chat Type:* `{$chat['type']}`\n";

        if (!empty($chat['title'])) {
            $info .= "📌 *Chat Title:* {$chat['title']}\n";
        }
        if ($isForum) {
            $info .= "🏷️ *Forum Group:* Yes\n";
        }
        if ($threadId) {
            $info .= "🧵 *Topic/Thread ID:* `{$threadId}`\n";
        }

        $this->sendTextMessage($bot, (string) $chat['id'], $info, $threadId);
    }

    protected function handleMyChatMember(array $myChatMember, AiBot $bot): void
    {
        $chat      = $myChatMember['chat'] ?? [];
        $newStatus = $myChatMember['new_chat_member']['status'] ?? '';
        $chatId    = (string) ($chat['id'] ?? '');
        $chatType  = $chat['type'] ?? 'unknown';
        $chatTitle = $chat['title'] ?? null;
        $isForum   = $chat['is_forum'] ?? false;

        if (in_array($newStatus, ['member', 'administrator'])) {
            AiBotDetectedChat::updateOrCreate(
                ['ai_bot_id' => $bot->id, 'chat_id' => $chatId],
                [
                    'chat_type'    => $chatType,
                    'chat_title'   => $chatTitle,
                    'username'     => $chat['username'] ?? null,
                    'is_forum'     => $isForum,
                    'last_seen_at' => now(),
                ]
            );

            if (in_array($chatType, ['group', 'supergroup'])) {
                $existing = AiBotGroup::where('ai_bot_id', $bot->id)
                    ->where('group_chat_id', $chatId)
                    ->whereNull('message_thread_id')
                    ->first();

                if (!$existing) {
                    AiBotGroup::create([
                        'ai_bot_id'        => $bot->id,
                        'group_name'       => $chatTitle ?? 'Group ' . $chatId,
                        'group_chat_id'    => $chatId,
                        'is_forum'         => $isForum,
                        'group_type'       => $chatType,
                        'is_active'        => true,
                        'auto_detected'    => true,
                        'last_activity_at' => now(),
                    ]);
                }
            }
        } elseif (in_array($newStatus, ['left', 'kicked'])) {
            AiBotDetectedChat::where('ai_bot_id', $bot->id)
                ->where('chat_id', $chatId)
                ->delete();
        }
    }

    protected function autoDetectGroup(array $chat, AiBot $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated): void
    {
        $chatId   = (string) $chat['id'];
        $chatType = $chat['type'] ?? 'unknown';

        $detectedChat = AiBotDetectedChat::updateOrCreate(
            ['ai_bot_id' => $bot->id, 'chat_id' => $chatId],
            [
                'chat_type'    => $chatType,
                'chat_title'   => $chat['title'] ?? null,
                'username'     => $chat['username'] ?? null,
                'is_forum'     => $isForum,
                'last_seen_at' => now(),
            ]
        );

        $existing = AiBotGroup::where('ai_bot_id', $bot->id)
            ->where('group_chat_id', $chatId)
            ->whereNull('message_thread_id')
            ->first();

        if (!$existing) {
            AiBotGroup::create([
                'ai_bot_id'        => $bot->id,
                'group_name'       => $chat['title'] ?? 'Group ' . $chatId,
                'group_chat_id'    => $chatId,
                'is_forum'         => $isForum,
                'group_type'       => $chatType,
                'is_active'        => true,
                'auto_detected'    => true,
                'last_activity_at' => now(),
            ]);
        } else {
            $existing->update(['last_activity_at' => now(), 'is_forum' => $isForum]);
        }

        if ($isTopicMessage && $threadId) {
            $topics    = $detectedChat->topics ?? [];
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
            unset($topic);

            if (!$topicExists) {
                $topics[] = [
                    'id'           => $threadId,
                    'name'         => $topicName ?? "Topic #{$threadId}",
                    'last_seen_at' => now()->toIsoString(),
                ];
            }
            $detectedChat->update(['topics' => $topics]);

            $existingTopic = AiBotGroup::where('ai_bot_id', $bot->id)
                ->where('group_chat_id', $chatId)
                ->where('message_thread_id', (string) $threadId)
                ->first();

            if (!$existingTopic) {
                $groupTitle = $chat['title'] ?? 'Group';
                $tName      = $topicName ?? "Topic #{$threadId}";

                AiBotGroup::create([
                    'ai_bot_id'         => $bot->id,
                    'group_name'        => "{$groupTitle} → {$tName}",
                    'group_chat_id'     => $chatId,
                    'message_thread_id' => (string) $threadId,
                    'topic_name'        => $tName,
                    'is_forum'          => true,
                    'group_type'        => $chatType,
                    'is_active'         => true,
                    'auto_detected'     => true,
                    'last_activity_at'  => now(),
                ]);
            }
        }
    }

    protected function autoDetectUser(array $from, AiBot $bot): void
    {
        $userId   = (string) $from['id'];
        $detected = AiBotDetectedChat::updateOrCreate(
            ['ai_bot_id' => $bot->id, 'chat_id' => $userId],
            [
                'chat_type'    => 'private',
                'username'     => $from['username'] ?? null,
                'first_name'   => $from['first_name'] ?? null,
                'last_name'    => $from['last_name'] ?? null,
                'is_forum'     => false,
                'last_seen_at' => now(),
            ]
        );

        $this->fetchProfilePhoto($bot, $userId, $detected);
    }

    protected function fetchProfilePhoto(AiBot $bot, string $userId, AiBotDetectedChat $detected): void
    {
        try {
            if ($detected->profile_photo_url && $detected->updated_at && $detected->updated_at->diffInHours(now()) < 24) {
                return;
            }

            $response = Http::get("https://api.telegram.org/bot{$bot->bot_token}/getUserProfilePhotos", [
                'user_id' => $userId,
                'limit'   => 1,
            ]);

            if (!$response->successful()) return;

            $result     = $response->json('result') ?? [];
            $totalCount = $result['total_count'] ?? 0;
            $photos     = $result['photos'] ?? [];

            if ($totalCount > 0 && !empty($photos)) {
                $photoSizes = $photos[0];
                $photoSize  = $photoSizes[min(1, count($photoSizes) - 1)] ?? $photoSizes[0];
                $fileId     = $photoSize['file_id'] ?? null;

                if (!$fileId) return;

                if ($detected->profile_photo_file_id === $fileId) {
                    $detected->touch();
                    return;
                }

                $fileResponse = Http::get("https://api.telegram.org/bot{$bot->bot_token}/getFile", ['file_id' => $fileId]);
                $filePath     = $fileResponse->json('result.file_path');

                if ($filePath) {
                    $photoUrl = "https://api.telegram.org/file/bot{$bot->bot_token}/{$filePath}";
                    $contents = @file_get_contents($photoUrl);

                    if ($contents) {
                        if ($detected->profile_photo_url && Storage::disk('public')->exists($detected->profile_photo_url)) {
                            Storage::disk('public')->delete($detected->profile_photo_url);
                        }

                        $filename = "ai_bot_avatars/{$userId}_" . time() . '.jpg';
                        Storage::disk('public')->put($filename, $contents);

                        $detected->update([
                            'profile_photo_url'     => $filename,
                            'profile_photo_file_id' => $fileId,
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning("AiBot: Failed to fetch profile photo for {$userId}: " . $e->getMessage());
        }
    }
}