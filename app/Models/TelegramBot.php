<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TelegramBot extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'bot_token',
        'bot_username',
        'webhook_token',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'bot_token' => 'encrypted',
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

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function groups()
    {
        return $this->hasMany(TelegramGroup::class);
    }

    public function channels()
    {
        return $this->hasMany(Channel::class, 'bot_id');
    }

    public function keywords()
    {
        return $this->hasMany(ForwardKeyword::class);
    }

    public function forwardLogs()
    {
        return $this->hasMany(ForwardLog::class);
    }

    public function scheduledForwards()
    {
        return $this->hasMany(ScheduledForward::class);
    }

    public function detectedChats()
    {
        return $this->hasMany(TelegramDetectedChat::class);
    }

    public function channelAuditLogs()
    {
        return $this->hasMany(ChannelAuditLog::class, 'bot_id');
    }
}