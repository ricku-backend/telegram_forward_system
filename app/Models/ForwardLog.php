<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForwardLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'from_chat_id',
        'from_user_id',
        'from_username',
        'to_group_ids',
        'keyword_used',
        'message_content',
        'message_type',
        'message_id',
        'forwarded_at',
    ];

    protected $casts = [
        'to_group_ids' => 'array',
        'forwarded_at' => 'datetime',
    ];

    // Relationships
    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    // Get source group name
    public function getSourceGroupNameAttribute()
    {
        $group = TelegramGroup::where('group_chat_id', $this->from_chat_id)->first();
        return $group ? $group->group_name : 'Unknown Group';
    }

    // Get target group names
    public function getTargetGroupNamesAttribute()
    {
        if (empty($this->to_group_ids)) {
            return [];
        }

        return TelegramGroup::whereIn('group_chat_id', $this->to_group_ids)
            ->pluck('group_name')
            ->toArray();
    }

    // Get message type icon
    public function getMessageTypeIconAttribute()
    {
        return match($this->message_type) {
            'text' => '💬',
            'photo' => '📷',
            'video' => '🎥',
            'document' => '📄',
            'audio' => '🎵',
            'voice' => '🎤',
            'video_note' => '🎬',
            'animation' => '🎞️',
            'sticker' => '😀',
            'location' => '📍',
            'contact' => '👤',
            default => '📱',
        };
    }
}
