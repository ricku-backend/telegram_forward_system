<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledForward extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'keyword',
        'message_content',
        'target_group_ids',
        'created_by_user_id',
        'created_by_username',
        'scheduled_at',
        'is_sent',
        'sent_at',
    ];

    protected $casts = [
        'target_group_ids' => 'array',
        'scheduled_at' => 'datetime',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
    ];

    // Relationships
    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('is_sent', false)
                    ->where('scheduled_at', '<=', now());
    }
}
