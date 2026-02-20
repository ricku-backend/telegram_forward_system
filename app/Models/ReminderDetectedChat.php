<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ReminderDetectedChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reminder_bot_id',
        'chat_id',
        'chat_type',
        'chat_title',
        'username',
        'first_name',
        'last_name',
        'profile_photo_url',
        'profile_photo_file_id',
        'is_forum',
        'topics',
        'last_seen_at',
    ];

    protected $casts = [
        'is_forum' => 'boolean',
        'topics' => 'array',
        'last_seen_at' => 'datetime',
    ];

    public function reminderBot()
    {
        return $this->belongsTo(ReminderBot::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->chat_title) {
            return $this->chat_title;
        }
        $name = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        return $name ?: ($this->username ? '@' . $this->username : 'Unknown');
    }

    public function getProfilePhotoFullUrlAttribute(): ?string
    {
        if ($this->profile_photo_url && Storage::disk('public')->exists($this->profile_photo_url)) {
            return Storage::disk('public')->url($this->profile_photo_url);
        }
        return null;
    }

    public function getInitialsAttribute(): string
    {
        $name = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        if (!$name) {
            $name = $this->username ?? $this->chat_title ?? '?';
        }
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($name, 0, 1));
    }
}