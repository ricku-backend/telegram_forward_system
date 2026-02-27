<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiBotLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ai_bot_id',
        'keyword_id',
        'chat_id',
        'chat_type',
        'chat_title',
        'username',
        'first_name',
        'user_id',
        'message_thread_id',
        'incoming_text',
        'matched_keyword',
        'match_type',
        'action',
        'reply_type',
        'reply_sent',
        'button_clicked',
        'error_message',
    ];

    public function aiBot()
    {
        return $this->belongsTo(AiBot::class);
    }

    public function keyword()
    {
        return $this->belongsTo(AiBotKeyword::class, 'keyword_id');
    }

    /**
     * Get the detected user chat record for profile photo.
     */
    public function detectedUser()
    {
        return $this->hasOne(AiBotDetectedChat::class, 'chat_id', 'user_id')
            ->where('ai_bot_id', $this->ai_bot_id)
            ->where('chat_type', 'private');
    }

    /**
     * Get the detected user (manual lookup, works better for eager loading).
     */
    public function getDetectedUserAttribute()
    {
        if ($this->relationLoaded('detectedUserLookup')) {
            return $this->getRelation('detectedUserLookup');
        }

        if (!$this->user_id || !$this->ai_bot_id) return null;

        return AiBotDetectedChat::where('ai_bot_id', $this->ai_bot_id)
            ->where('chat_id', $this->user_id)
            ->where('chat_type', 'private')
            ->first();
    }

    public function getActionBadgeAttribute(): array
    {
        return match ($this->action) {
            'replied'        => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => '✅ Replied'],
            'default_reply'  => ['bg' => 'bg-cyan-100 dark:bg-cyan-500/15', 'text' => 'text-cyan-700 dark:text-cyan-400', 'label' => '💬 Default'],
            'no_match'       => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => '❓ No Match'],
            'button_clicked' => ['bg' => 'bg-purple-100 dark:bg-purple-500/15', 'text' => 'text-purple-700 dark:text-purple-400', 'label' => '🔘 Button'],
            'start'          => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => '👋 Start'],
            'error'          => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => '❌ Error'],
            default          => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->action)],
        };
    }
}