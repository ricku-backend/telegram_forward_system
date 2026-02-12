<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForwardAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'keyword_used',
        'from_user_id',
        'from_username',
        'from_chat_id',
        'message_id',
        'message_type',
        'message_content',
        'to_group_ids',
        'forwarded_at',
    ];

    protected $casts = [
        'to_group_ids' => 'array',
        'forwarded_at' => 'datetime',
        'from_user_id' => 'integer',
        'from_chat_id' => 'integer',
        'message_id' => 'integer',
    ];

    // Relationships
    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('forwarded_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('forwarded_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('forwarded_at', now()->month)
            ->whereYear('forwarded_at', now()->year);
    }
}
