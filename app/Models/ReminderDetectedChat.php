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

    /**
     * Display name for the detected chat.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->chat_type === 'private') {
            $name = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
            if ($name) return $name;
            if ($this->username) return '@' . $this->username;
            return 'User #' . $this->chat_id;
        }
        return $this->chat_title ?? $this->username ?? 'Chat #' . $this->chat_id;
    }

    /**
     * Get initials for avatar fallback.
     */
    public function getInitialsAttribute(): string
    {
        if ($this->first_name) {
            $initials = strtoupper(substr($this->first_name, 0, 1));
            if ($this->last_name) {
                $initials .= strtoupper(substr($this->last_name, 0, 1));
            }
            return $initials;
        }
        if ($this->username) {
            return strtoupper(substr($this->username, 0, 2));
        }
        return '??';
    }

    /**
     * Get full URL for profile photo.
     */
    public function getProfilePhotoFullUrlAttribute(): ?string
    {
        if ($this->profile_photo_url) {
            if (str_starts_with($this->profile_photo_url, 'http')) {
                return $this->profile_photo_url;
            }
            return Storage::disk('public')->url($this->profile_photo_url);
        }
        return null;
    }
}