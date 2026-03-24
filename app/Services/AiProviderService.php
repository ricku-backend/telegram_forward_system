<?php

namespace App\Services;

use App\Models\AiBot;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AiProviderService
{
    /**
     * Generate AI reply — now supports optional image/PDF media.
     *
     * @param AiBot       $bot
     * @param string      $userMessage
     * @param string|null $instructionOverride
     * @param array|null  $mediaData  ['mime_type' => '...', 'data' => '<base64>']
     */
    public function generateReply(AiBot $bot, string $userMessage, ?string $instructionOverride = null, ?array $mediaData = null): array
    {
        $provider = $bot->ai_provider;
        $token    = $bot->getResolvedAiToken();

        Log::info('AiProviderService::generateReply called', [
            'bot_id'           => $bot->id,
            'provider'         => $provider,
            'has_token'        => !empty($token),
            'use_global_token' => $bot->ai_use_global_token,
            'ai_model'         => $bot->ai_model,
            'has_media'        => !empty($mediaData),
        ]);

        if (!$token) {
            Log::error('AiProviderService: No token resolved', [
                'bot_id'           => $bot->id,
                'provider'         => $provider,
                'use_global_token' => $bot->ai_use_global_token,
                'has_own_token'    => !empty($bot->ai_api_token),
            ]);
            return ['success' => false, 'reply' => null, 'error' => 'No API token configured', 'tokens_used' => 0];
        }

        $tokenTrimmed = trim($token);
        if (strlen($tokenTrimmed) < 10) {
            return ['success' => false, 'reply' => null, 'error' => 'API token appears invalid.', 'tokens_used' => 0];
        }

        $systemInstruction = $this->buildSystemInstruction($bot, $instructionOverride);

        try {
            return match ($provider) {
                'gemini' => $this->callGemini($tokenTrimmed, $bot, $userMessage, $systemInstruction, $mediaData),
                'openai' => $this->callOpenAI($tokenTrimmed, $bot, $userMessage, $systemInstruction, $mediaData),
                default  => ['success' => false, 'reply' => null, 'error' => "Unknown provider: {$provider}", 'tokens_used' => 0],
            };
        } catch (\Exception $e) {
            Log::error("AI Provider exception [{$provider}]: " . $e->getMessage(), [
                'bot_id' => $bot->id, 'trace' => $e->getTraceAsString(),
            ]);
            return ['success' => false, 'reply' => null, 'error' => $e->getMessage(), 'tokens_used' => 0];
        }
    }

    protected function buildSystemInstruction(AiBot $bot, ?string $override = null): string
    {
        $parts = [];

        $baseInstruction = $override ?: $bot->ai_system_instruction;
        if ($baseInstruction) {
            $parts[] = $baseInstruction;
        } else {
            $parts[] = "You are a helpful assistant bot named \"{$bot->name}\". Answer questions clearly and concisely.";
        }

        if ($bot->ai_knowledge_base) {
            $parts[] = "\n\n--- KNOWLEDGE BASE ---\nUse the following information to answer questions accurately:\n\n" . $bot->ai_knowledge_base;
        }

        if ($bot->ai_knowledge_file_path && Storage::disk('public')->exists($bot->ai_knowledge_file_path)) {
            try {
                $fileContent = Storage::disk('public')->get($bot->ai_knowledge_file_path);
                if ($fileContent) {
                    $fileContent = mb_substr($fileContent, 0, 15000);
                    $parts[] = "\n\n--- KNOWLEDGE FILE ({$bot->ai_knowledge_file_name}) ---\n\n" . $fileContent;
                }
            } catch (\Exception $e) {
                Log::warning("AiBot: Failed to read knowledge file: " . $e->getMessage());
            }
        }

        $parts[] = "\n\n--- GUIDELINES ---";
        $parts[] = "- Reply in the same language as the user's message.";
        $parts[] = "- Keep responses concise but helpful.";
        $parts[] = "- If you don't know something, say so honestly.";
        $parts[] = "- Do NOT use markdown headers (# or ##). Use plain text or simple formatting.";
        $parts[] = "- You can use *bold* and _italic_ for Telegram formatting.";

        return implode("\n", $parts);
    }

    /**
     * Call Gemini API — supports text + optional image/PDF via inline base64.
     */
    protected function callGemini(string $token, AiBot $bot, string $userMessage, string $systemInstruction, ?array $mediaData = null): array
    {
        $model     = $bot->ai_model ?: 'gemini-2.5-flash';
        $maxTokens = $bot->ai_max_tokens ?: 1000;
        $temp      = $bot->ai_temperature ?? 0.7;

        // v1beta ONLY — v1 does NOT support system_instruction
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$token}";

        // ─── Build user content parts — text + optional media ───
        $userParts = [];

        // ─── FIX: If media attached, add it as inline_data BEFORE the text ───
        if ($mediaData && !empty($mediaData['data']) && !empty($mediaData['mime_type'])) {
            $userParts[] = [
                'inline_data' => [
                    'mime_type' => $mediaData['mime_type'],
                    'data'      => $mediaData['data'], // base64 encoded
                ],
            ];
        }

        // Add text part
        $userParts[] = ['text' => $userMessage ?: 'Please analyze this.'];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => $userParts,
                ],
            ],
            'generationConfig' => [
                'maxOutputTokens' => (int) $maxTokens,
                'temperature'     => (float) $temp,
            ],
            'safetySettings' => [
                ['category' => 'HARM_CATEGORY_HARASSMENT',        'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_HATE_SPEECH',       'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_ONLY_HIGH'],
            ],
        ];

        Log::info("AiBot Gemini request", [
            'bot_id'     => $bot->id,
            'model'      => $model,
            'endpoint'   => 'v1beta',
            'has_media'  => !empty($mediaData),
            'media_type' => $mediaData['mime_type'] ?? null,
            'msg'        => mb_substr($userMessage, 0, 100),
        ]);

        $response = Http::timeout(60)->post($url, $payload);

        // 429 — rate limited, fail fast
        if ($response->status() === 429) {
            Log::warning("Gemini rate limited (429)", ['bot_id' => $bot->id, 'model' => $model]);
            return ['success' => false, 'reply' => null, 'error' => 'Rate limit exceeded (429)', 'tokens_used' => 0];
        }

        // 404 — model not found, try fallback
        if ($response->status() === 404) {
            $fallbackModel = 'gemini-1.5-flash';
            Log::warning("Gemini 404 for [{$model}], trying fallback [{$fallbackModel}]", ['bot_id' => $bot->id]);
            $fallbackUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$fallbackModel}:generateContent?key={$token}";
            $response    = Http::timeout(60)->post($fallbackUrl, $payload);
        }

        if (!$response->successful()) {
            $errorBody = $response->json();
            $errorMsg  = $errorBody['error']['message'] ?? $response->body();
            $errorCode = $errorBody['error']['code'] ?? $response->status();

            Log::error("Gemini API error", [
                'bot_id'      => $bot->id,
                'http_status' => $response->status(),
                'error_code'  => $errorCode,
                'error_msg'   => $errorMsg,
                'full_body'   => mb_substr($response->body(), 0, 1000),
            ]);

            return [
                'success'     => false,
                'reply'       => null,
                'error'       => "Gemini error ({$response->status()}): " . mb_substr($errorMsg, 0, 500),
                'tokens_used' => 0,
            ];
        }

        $data        = $response->json();
        $blockReason = $data['promptFeedback']['blockReason'] ?? null;

        if ($blockReason) {
            Log::warning("Gemini blocked", ['bot_id' => $bot->id, 'reason' => $blockReason]);
            return ['success' => false, 'reply' => null, 'error' => "Blocked: {$blockReason}", 'tokens_used' => 0];
        }

        $candidates = $data['candidates'] ?? [];
        $replyText  = null;

        if (!empty($candidates)) {
            $contentParts = $candidates[0]['content']['parts'] ?? [];
            foreach ($contentParts as $part) {
                if (isset($part['text'])) {
                    $replyText = $part['text'];
                    break;
                }
            }
        }

        if (!$replyText) {
            $finishReason = $candidates[0]['finishReason'] ?? 'UNKNOWN';
            Log::warning("Gemini empty response", [
                'bot_id'        => $bot->id,
                'finish_reason' => $finishReason,
            ]);
            return ['success' => false, 'reply' => null, 'error' => "Empty response. Reason: {$finishReason}", 'tokens_used' => 0];
        }

        $usageMetadata = $data['usageMetadata'] ?? [];
        $tokensUsed    = ($usageMetadata['promptTokenCount'] ?? 0) + ($usageMetadata['candidatesTokenCount'] ?? 0);

        Log::info("AiBot Gemini success", ['bot_id' => $bot->id, 'tokens' => $tokensUsed, 'has_media' => !empty($mediaData)]);

        return ['success' => true, 'reply' => trim($replyText), 'error' => null, 'tokens_used' => $tokensUsed];
    }

    /**
     * Call OpenAI — supports vision for images (not PDF).
     */
    protected function callOpenAI(string $token, AiBot $bot, string $userMessage, string $systemInstruction, ?array $mediaData = null): array
    {
        $model     = $bot->ai_model ?: 'gpt-4o-mini';
        $maxTokens = $bot->ai_max_tokens ?: 1000;
        $temp      = $bot->ai_temperature ?? 0.7;

        $isNewerModel = str_starts_with($model, 'gpt-4o')
                     || str_starts_with($model, 'o1')
                     || str_starts_with($model, 'o3');

        // ─── Build user message content ───
        if ($mediaData && !empty($mediaData['data']) && str_starts_with($mediaData['mime_type'], 'image/')) {
            // OpenAI vision — image as base64 data URL
            $userContent = [
                [
                    'type' => 'text',
                    'text' => $userMessage ?: 'Please analyze this image.',
                ],
                [
                    'type'      => 'image_url',
                    'image_url' => [
                        'url' => "data:{$mediaData['mime_type']};base64,{$mediaData['data']}",
                    ],
                ],
            ];
            // Force vision-capable model
            if (!str_starts_with($model, 'gpt-4o') && $model !== 'gpt-4-turbo') {
                $model = 'gpt-4o-mini';
            }
        } else {
            $userContent = $userMessage;
        }

        $payload = [
            'model'       => $model,
            'temperature' => (float) $temp,
            'messages'    => [
                ['role' => 'system', 'content' => $systemInstruction],
                ['role' => 'user',   'content' => $userContent],
            ],
        ];

        if ($isNewerModel) {
            $payload['max_completion_tokens'] = (int) $maxTokens;
        } else {
            $payload['max_tokens'] = (int) $maxTokens;
        }

        Log::info("AiBot OpenAI request", [
            'bot_id'    => $bot->id,
            'model'     => $model,
            'has_media' => !empty($mediaData),
        ]);

        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type'  => 'application/json',
            ])
            ->post('https://api.openai.com/v1/chat/completions', $payload);

        if (!$response->successful()) {
            $errorBody = $response->json();
            $errorMsg  = $errorBody['error']['message'] ?? $response->body();
            $errorType = $errorBody['error']['type'] ?? 'unknown';
            $errorCode = $errorBody['error']['code'] ?? null;

            Log::error("OpenAI API error", [
                'bot_id'      => $bot->id,
                'http_status' => $response->status(),
                'error_type'  => $errorType,
                'error_code'  => $errorCode,
                'error_msg'   => $errorMsg,
                'full_body'   => mb_substr($response->body(), 0, 1000),
            ]);

            return [
                'success'     => false,
                'reply'       => null,
                'error'       => "OpenAI error ({$response->status()}): " . mb_substr($errorMsg, 0, 500),
                'tokens_used' => 0,
            ];
        }

        $data      = $response->json();
        $replyText = $data['choices'][0]['message']['content'] ?? null;

        if (!$replyText) {
            $finishReason = $data['choices'][0]['finish_reason'] ?? 'unknown';
            return ['success' => false, 'reply' => null, 'error' => 'OpenAI returned empty response', 'tokens_used' => 0];
        }

        $tokensUsed = $data['usage']['total_tokens'] ?? 0;
        Log::info("AiBot OpenAI success", ['bot_id' => $bot->id, 'tokens' => $tokensUsed]);

        return ['success' => true, 'reply' => trim($replyText), 'error' => null, 'tokens_used' => $tokensUsed];
    }
}