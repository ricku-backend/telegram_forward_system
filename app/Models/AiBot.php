<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AiBot extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'bot_token',
        'bot_username',
        'webhook_token',
        'is_active',
        'welcome_message',
        'default_reply',
        'respond_in_groups',
        'respond_in_private',
        'auto_delete_logs_days',
    ];

    protected $casts = [
        'is_active'          => 'boolean',
        'respond_in_groups'  => 'boolean',
        'respond_in_private' => 'boolean',
        'bot_token'          => 'encrypted',
        'auto_delete_logs_days' => 'integer',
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
        return $this->hasMany(AiBotDetectedChat::class);
    }

    public function groups()
    {
        return $this->hasMany(AiBotGroup::class);
    }

    public function keywords()
    {
        return $this->hasMany(AiBotKeyword::class);
    }

    public function logs()
    {
        return $this->hasMany(AiBotLog::class);
    }

    public function detectedGroups()
    {
        return $this->detectedChats()->whereIn('chat_type', ['group', 'supergroup']);
    }

    public function detectedUsers()
    {
        return $this->detectedChats()->where('chat_type', 'private');
    }
}