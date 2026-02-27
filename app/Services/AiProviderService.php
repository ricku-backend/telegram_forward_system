<?php

namespace App\Services;

use App\Models\AiBot;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AiProviderService
{
    /**
     * Generate AI reply for a user message.
     */
    public function generateReply(AiBot $bot, string $userMessage, ?string $instructionOverride = null): array
    {
        $provider = $bot->ai_provider;
        $token    = $bot->getResolvedAiToken();

        if (!$token) {
            return [
                'success'     => false,
                'reply'       => null,
                'error'       => 'No API token configured',
                'tokens_used' => 0,
            ];
        }

        $systemInstruction = $this->buildSystemInstruction($bot, $instructionOverride);

        try {
            return match ($provider) {
                'gemini' => $this->callGemini($token, $bot, $userMessage, $systemInstruction),
                'openai' => $this->callOpenAI($token, $bot, $userMessage, $systemInstruction),
                default  => ['success' => false, 'reply' => null, 'error' => "Unknown provider: {$provider}", 'tokens_used' => 0],
            };
        } catch (\Exception $e) {
            Log::error("AI Provider error [{$provider}]: " . $e->getMessage(), [
                'bot_id' => $bot->id,
                'trace'  => $e->getTraceAsString(),
            ]);
            return [
                'success'     => false,
                'reply'       => null,
                'error'       => $e->getMessage(),
                'tokens_used' => 0,
            ];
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

    protected function callGemini(string $token, AiBot $bot, string $userMessage, string $systemInstruction): array
    {
        $model     = $bot->ai_model ?: 'gemini-2.0-flash';
        $maxTokens = $bot->ai_max_tokens ?: 1000;
        $temp      = $bot->ai_temperature ?? 0.7;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$token}";

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemInstruction],
                ],
            ],
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => [
                        ['text' => $userMessage],
                    ],
                ],
            ],
            'generationConfig' => [
                'maxOutputTokens' => $maxTokens,
                'temperature'     => (float) $temp,
            ],
            'safetySettings' => [
                ['category' => 'HARM_CATEGORY_HARASSMENT', 'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_HATE_SPEECH', 'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_ONLY_HIGH'],
            ],
        ];

        Log::info("AiBot Gemini request", [
            'bot_id' => $bot->id,
            'model'  => $model,
            'msg'    => mb_substr($userMessage, 0, 100),
        ]);

        $maxRetries = 3;
        $response   = null;

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            $response = Http::timeout(30)->post($url, $payload);

            if ($response->status() === 429) {
                Log::warning("Gemini rate limited (attempt {$attempt}/{$maxRetries})", ['bot_id' => $bot->id]);
                if ($attempt < $maxRetries) {
                    sleep(pow(2, $attempt));
                    continue;
                }
                return [
                    'success'     => false,
                    'reply'       => null,
                    'error'       => 'Rate limit exceeded (429). Please wait and try again.',
                    'tokens_used' => 0,
                ];
            }
            break;
        }

        if (!$response->successful()) {
            $errorBody = $response->json();
            $errorMsg  = $errorBody['error']['message'] ?? $response->body();
            Log::error("Gemini API error", [
                'bot_id' => $bot->id,
                'status' => $response->status(),
                'error'  => $errorMsg,
            ]);
            return [
                'success'     => false,
                'reply'       => null,
                'error'       => "Gemini error ({$response->status()}): " . mb_substr($errorMsg, 0, 500),
                'tokens_used' => 0,
            ];
        }

        $data = $response->json();

        $blockReason = $data['promptFeedback']['blockReason'] ?? null;
        if ($blockReason) {
            return ['success' => false, 'reply' => null, 'error' => "Blocked: {$blockReason}", 'tokens_used' => 0];
        }

        $candidates = $data['candidates'] ?? [];
        $replyText  = null;

        if (!empty($candidates)) {
            $parts = $candidates[0]['content']['parts'] ?? [];
            foreach ($parts as $part) {
                if (isset($part['text'])) {
                    $replyText = $part['text'];
                    break;
                }
            }
        }

        if (!$replyText) {
            $finishReason = $candidates[0]['finishReason'] ?? 'UNKNOWN';
            return ['success' => false, 'reply' => null, 'error' => "Empty response. Reason: {$finishReason}", 'tokens_used' => 0];
        }

        $usageMetadata = $data['usageMetadata'] ?? [];
        $tokensUsed    = ($usageMetadata['promptTokenCount'] ?? 0) + ($usageMetadata['candidatesTokenCount'] ?? 0);

        Log::info("AiBot Gemini success", ['bot_id' => $bot->id, 'tokens' => $tokensUsed]);

        return ['success' => true, 'reply' => trim($replyText), 'error' => null, 'tokens_used' => $tokensUsed];
    }

    protected function callOpenAI(string $token, AiBot $bot, string $userMessage, string $systemInstruction): array
    {
        $model     = $bot->ai_model ?: 'gpt-3.5-turbo';
        $maxTokens = $bot->ai_max_tokens ?: 1000;
        $temp      = $bot->ai_temperature ?? 0.7;

        $payload = [
            'model'       => $model,
            'max_tokens'  => $maxTokens,
            'temperature' => (float) $temp,
            'messages'    => [
                ['role' => 'system', 'content' => $systemInstruction],
                ['role' => 'user', 'content' => $userMessage],
            ],
        ];

        Log::info("AiBot OpenAI request", ['bot_id' => $bot->id, 'model' => $model]);

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type'  => 'application/json',
            ])
            ->post('https://api.openai.com/v1/chat/completions', $payload);

        if (!$response->successful()) {
            $errorBody = $response->json();
            $errorMsg  = $errorBody['error']['message'] ?? $response->body();
            Log::error("OpenAI API error", ['bot_id' => $bot->id, 'status' => $response->status(), 'error' => $errorMsg]);
            return ['success' => false, 'reply' => null, 'error' => "OpenAI error ({$response->status()}): " . mb_substr($errorMsg, 0, 500), 'tokens_used' => 0];
        }

        $data      = $response->json();
        $replyText = $data['choices'][0]['message']['content'] ?? null;

        if (!$replyText) {
            return ['success' => false, 'reply' => null, 'error' => 'OpenAI returned empty response', 'tokens_used' => 0];
        }

        $tokensUsed = $data['usage']['total_tokens'] ?? 0;

        Log::info("AiBot OpenAI success", ['bot_id' => $bot->id, 'tokens' => $tokensUsed]);

        return ['success' => true, 'reply' => trim($replyText), 'error' => null, 'tokens_used' => $tokensUsed];
    }
}