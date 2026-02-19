<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'group_name',
        'group_chat_id',
        'message_thread_id',
        'topic_name',
        'is_forum',
        'group_type',
        'department',
        'is_active',
        'auto_detected',
        'last_activity_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_forum' => 'boolean',
        'auto_detected' => 'boolean',
        'last_activity_at' => 'datetime',
    ];

    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_telegram_groups')
                    ->withTimestamps();
    }

    /**
     * Get display name including topic.
     */
    public function getFullNameAttribute(): string
    {
        if ($this->topic_name) {
            return $this->group_name . ' → ' . $this->topic_name;
        }
        return $this->group_name;
    }

    /**
     * Check if this is a topic entry.
     */
    public function isTopic(): bool
    {
        return !empty($this->message_thread_id);
    }
}