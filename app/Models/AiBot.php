<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AiBot extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'bot_token',
        'bot_username',
        'webhook_token',
        'is_active',
        'welcome_message',
        'default_reply',
        'respond_in_groups',
        'respond_in_private',
        'auto_delete_logs_days',
        // AI fields
        'ai_provider',
        'ai_api_token',
        'ai_model',
        'ai_system_instruction',
        'ai_knowledge_base',
        'ai_knowledge_file_path',
        'ai_knowledge_file_name',
        'ai_use_global_token',
        'ai_max_tokens',
        'ai_temperature',
        'ai_total_tokens_used',
    ];

    protected $casts = [
        'is_active'              => 'boolean',
        'respond_in_groups'      => 'boolean',
        'respond_in_private'     => 'boolean',
        'bot_token'              => 'encrypted',
        'ai_api_token'           => 'encrypted',
        'auto_delete_logs_days'  => 'integer',
        'ai_use_global_token'    => 'boolean',
        'ai_max_tokens'          => 'integer',
        'ai_temperature'         => 'decimal:1',
        'ai_total_tokens_used'   => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($bot) {
            if (empty($bot->webhook_token)) {
                $bot->webhook_token = Str::random(64);
            }
        });
    }

    // ─── Relationships ───

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function detectedChats()
    {
        return $this->hasMany(AiBotDetectedChat::class);
    }

    public function groups()
    {
        return $this->hasMany(AiBotGroup::class);
    }

    public function keywords()
    {
        return $this->hasMany(AiBotKeyword::class);
    }

    public function logs()
    {
        return $this->hasMany(AiBotLog::class);
    }

    public function detectedGroups()
    {
        return $this->detectedChats()->whereIn('chat_type', ['group', 'supergroup']);
    }

    public function detectedUsers()
    {
        return $this->detectedChats()->where('chat_type', 'private');
    }

    // ─── AI Methods ───

    /**
     * Check if AI is enabled and configured on this bot.
     */
    public function isAiEnabled(): bool
    {
        if (empty($this->ai_provider)) {
            return false;
        }

        $token = $this->getResolvedAiToken();
        return !empty($token);
    }

    /**
     * Get the resolved AI API token (own token or global).
     */
    public function getResolvedAiToken(): ?string
    {
        // If using own token (not global)
        if (!$this->ai_use_global_token && $this->ai_api_token) {
            return $this->ai_api_token;
        }

        // If using global token
        if ($this->ai_use_global_token) {
            return $this->getGlobalToken($this->ai_provider);
        }

        // Fallback: try own token anyway
        if ($this->ai_api_token) {
            return $this->ai_api_token;
        }

        return null;
    }

    /**
     * Get global token from site_settings or config/env.
     */
    protected function getGlobalToken(?string $provider): ?string
    {
        if (!$provider) return null;

        // Check site_settings table first
        try {
            if ($provider === 'gemini') {
                $token = \App\Models\SiteSetting::getAiBotGeminiToken();
                if ($token) return $token;
            }

            if ($provider === 'openai') {
                $token = \App\Models\SiteSetting::getAiBotOpenAIToken();
                if ($token) return $token;
            }
        } catch (\Exception $e) {
            // SiteSetting methods might not exist yet
        }

        // Fall back to env
        return match ($provider) {
            'gemini' => env('AIBOT_GEMINI_TOKEN'),
            'openai' => env('AIBOT_OPENAI_TOKEN'),
            default  => null,
        };
    }
}