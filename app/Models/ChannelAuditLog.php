<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChannelAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'channel_id',
        'bot_id',
        'event_type',
        'user_id',
        'username',
        'first_name',
        'last_name',
        'member_count_before',
        'member_count_after',
        'message_text',
        'forwarded_to',
        'metadata',
        'occurred_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'occurred_at' => 'datetime',
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    public function bot()
    {
        return $this->belongsTo(TelegramBot::class, 'bot_id');
    }

    public function telegramBot()
    {
        return $this->bot();
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('event_type', $type);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('occurred_at');
    }
}
