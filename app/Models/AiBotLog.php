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
        'error_message',
        'button_clicked',
    ];

    public function aiBot()
    {
        return $this->belongsTo(AiBot::class);
    }

    public function keyword()
    {
        return $this->belongsTo(AiBotKeyword::class, 'keyword_id');
    }

    public function getActionBadgeAttribute(): array
    {
        return match ($this->action) {
            'replied'        => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => '✅ Replied'],
            'no_match'       => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => '⬜ No Match'],
            'button_clicked' => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => '🔘 Button'],
            'start'          => ['bg' => 'bg-purple-100 dark:bg-purple-500/15', 'text' => 'text-purple-700 dark:text-purple-400', 'label' => '🚀 Start'],
            'error'          => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => '❌ Error'],
            'default_reply'  => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => '💬 Default'],
            default          => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->action)],
        };
    }

    public function getDisplayNameAttribute(): string
    {
        $name = trim(($this->first_name ?? '') . ' ' . ($this->username ? '@' . $this->username : ''));
        return $name ?: 'User #' . ($this->user_id ?? $this->chat_id);
    }
}