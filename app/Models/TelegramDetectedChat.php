<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TelegramDetectedChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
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

    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    /**
     * Get display name for the chat.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->chat_title) {
            return $this->chat_title;
        }

        $name = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        return $name ?: ($this->username ? '@' . $this->username : 'Unknown');
    }

    /**
     * Get the full URL to the profile photo.
     */
    public function getProfilePhotoFullUrlAttribute(): ?string
    {
        if ($this->profile_photo_url && Storage::disk('public')->exists($this->profile_photo_url)) {
            return Storage::disk('public')->url($this->profile_photo_url);
        }
        return null;
    }

    /**
     * Get initials for fallback avatar.
     */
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

    /**
     * Get chat type badge color.
     */
    public function getTypeBadgeAttribute(): array
    {
        return match ($this->chat_type) {
            'supergroup' => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => 'Supergroup'],
            'group' => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => 'Group'],
            'channel' => ['bg' => 'bg-purple-100 dark:bg-purple-500/15', 'text' => 'text-purple-700 dark:text-purple-400', 'label' => 'Channel'],
            'private' => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => 'Private'],
            default => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->chat_type ?? 'Unknown')],
        };
    }
}