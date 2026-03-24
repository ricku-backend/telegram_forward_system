<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    use HasFactory;

    protected $fillable = [
        'bot_id',
        'channel_id',
        'channel_name',
        'channel_username',
        'member_count',
        'description',
        'is_active',
        'webhook_connected',
    ];

    protected $casts = [
        'member_count' => 'integer',
        'is_active' => 'boolean',
        'webhook_connected' => 'boolean',
    ];

    public function bot()
    {
        return $this->belongsTo(TelegramBot::class, 'bot_id');
    }

    public function telegramBot()
    {
        return $this->bot();
    }

    public function auditLogs()
    {
        return $this->hasMany(ChannelAuditLog::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getFormattedMemberCountAttribute(): string
    {
        $count = (int) $this->member_count;

        if ($count >= 1000000) {
            return round($count / 1000000, 1) . 'M';
        }

        if ($count >= 1000) {
            return round($count / 1000, 1) . 'K';
        }

        return (string) $count;
    }
}
