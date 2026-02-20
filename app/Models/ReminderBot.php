<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReminderBot extends Model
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

    public function detectedChats()
    {
        return $this->hasMany(ReminderDetectedChat::class);
    }

    public function groups()
    {
        return $this->hasMany(ReminderGroup::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function logs()
    {
        return $this->hasMany(ReminderLog::class);
    }

    /**
     * Get detected groups only (not private chats).
     */
    public function detectedGroups()
    {
        return $this->detectedChats()->whereIn('chat_type', ['group', 'supergroup']);
    }

    /**
     * Get detected users only (private chats = users who sent messages in groups).
     */
    public function detectedUsers()
    {
        return $this->detectedChats()->where('chat_type', 'private');
    }
}