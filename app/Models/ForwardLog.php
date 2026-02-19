<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ForwardLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'from_chat_id',
        'from_user_id',
        'from_username',
        'from_avatar_url',
        'to_group_ids',
        'keyword_used',
        'message_content',
        'message_type',
        'media_file_id',
        'media_file_unique_id',
        'media_mime_type',
        'media_file_name',
        'media_file_size',
        'media_width',
        'media_height',
        'media_duration',
        'media_thumbnail_file_id',
        'message_id',
        'forwarded_at',
    ];

    protected $casts = [
        'to_group_ids' => 'array',
        'forwarded_at' => 'datetime',
    ];

    // Relationships
    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    /**
     * Get the full URL to the sender's avatar.
     */
    public function getAvatarFullUrlAttribute(): ?string
    {
        if ($this->from_avatar_url && Storage::disk('public')->exists($this->from_avatar_url)) {
            return Storage::disk('public')->url($this->from_avatar_url);
        }
        return null;
    }

    /**
     * Check if this log has viewable media.
     */
    public function getHasMediaAttribute(): bool
    {
        return !empty($this->media_file_id);
    }

    /**
     * Check if the media is an image type.
     */
    public function getIsImageAttribute(): bool
    {
        return in_array($this->message_type, ['photo', 'sticker']);
    }

    /**
     * Check if the media is a video type.
     */
    public function getIsVideoAttribute(): bool
    {
        return in_array($this->message_type, ['video', 'video_note', 'animation']);
    }

    /**
     * Check if the media is a file/document type.
     */
    public function getIsFileAttribute(): bool
    {
        return in_array($this->message_type, ['document', 'audio', 'voice']);
    }

    /**
     * Get a human-readable file size.
     */
    public function getFormattedFileSizeAttribute(): ?string
    {
        if (!$this->media_file_size) return null;

        $bytes = $this->media_file_size;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }

    /**
     * Get media display info for the UI.
     */
    public function getMediaInfoAttribute(): ?string
    {
        if (!$this->has_media) return null;

        $parts = [];
        if ($this->media_file_name) {
            $parts[] = $this->media_file_name;
        }
        if ($this->media_width && $this->media_height) {
            $parts[] = "{$this->media_width}×{$this->media_height}";
        }
        if ($this->media_duration) {
            $mins = floor($this->media_duration / 60);
            $secs = $this->media_duration % 60;
            $parts[] = sprintf('%d:%02d', $mins, $secs);
        }
        if ($this->formatted_file_size) {
            $parts[] = $this->formatted_file_size;
        }

        return implode(' • ', $parts);
    }

    // Get source group name
    public function getSourceGroupNameAttribute()
    {
        $group = TelegramGroup::where('group_chat_id', $this->from_chat_id)->first();
        return $group ? $group->group_name : 'Unknown Group';
    }

    // Get target group names
    public function getTargetGroupNamesAttribute()
    {
        if (empty($this->to_group_ids)) {
            return [];
        }

        return TelegramGroup::whereIn('group_chat_id', $this->to_group_ids)
            ->pluck('group_name')
            ->toArray();
    }

    // Alias for dashboard view compatibility
    public function getTargetGroupsAttribute()
    {
        return $this->target_group_names;
    }

    // Get type icon
    public function getTypeIconAttribute()
    {
        return $this->message_type_icon;
    }

    // Get message type icon
    public function getMessageTypeIconAttribute()
    {
        return match($this->message_type) {
            'text' => '💬',
            'photo' => '📷',
            'video' => '🎥',
            'document' => '📄',
            'audio' => '🎵',
            'voice' => '🎤',
            'video_note' => '🎬',
            'animation' => '🎞️',
            'sticker' => '😀',
            'location' => '📍',
            'contact' => '👤',
            default => '📱',
        };
    }
}