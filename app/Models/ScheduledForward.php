<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ScheduledForward extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'keyword',
        'message_content',
        'message_type',
        'media_file_id',
        'media_mime_type',
        'media_file_name',
        'media_file_size',
        'media_local_path',
        'target_group_ids',
        'target_channel_ids',
        'created_by_user_id',
        'created_by_username',
        'scheduled_at',
        'is_sent',
        'sent_at',
    ];

    protected $casts = [
        'target_group_ids' => 'array',
        'target_channel_ids' => 'array',
        'scheduled_at' => 'datetime',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    // ──────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('is_sent', false)
                    ->where('scheduled_at', '<=', now());
    }

    // ──────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────

    /**
     * Check if this scheduled message has media attached.
     */
    public function getHasMediaAttribute(): bool
    {
        return !empty($this->media_file_id) || !empty($this->media_local_path);
    }

    /**
     * Get the status label.
     */
    public function getStatusAttribute(): string
    {
        if ($this->is_sent) return 'sent';
        if ($this->scheduled_at <= now()) return 'overdue';
        return 'pending';
    }

    /**
     * Get the status badge config.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'sent' => [
                'bg' => 'bg-green-100 dark:bg-green-500/15',
                'text' => 'text-green-700 dark:text-green-400',
                'label' => 'Sent',
                'icon' => '✓',
            ],
            'overdue' => [
                'bg' => 'bg-red-100 dark:bg-red-500/15',
                'text' => 'text-red-700 dark:text-red-400',
                'label' => 'Overdue',
                'icon' => '!',
            ],
            default => [
                'bg' => 'bg-amber-100 dark:bg-amber-500/15',
                'text' => 'text-amber-700 dark:text-amber-400',
                'label' => 'Pending',
                'icon' => '⏳',
            ],
        };
    }

    /**
     * Get the message type icon.
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->message_type) {
            'photo' => '📷',
            'video' => '🎥',
            'document' => '📄',
            'audio' => '🎵',
            'animation' => '🎞️',
            default => '💬',
        };
    }

    /**
     * Human-readable file size.
     */
    public function getMediaFileSizeHumanAttribute(): ?string
    {
        if (!$this->media_file_size) return null;

        $bytes = $this->media_file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }

    /**
     * Get the local media URL.
     */
    public function getMediaUrlAttribute(): ?string
    {
        if ($this->media_local_path && Storage::disk('public')->exists($this->media_local_path)) {
            return asset('storage/' . $this->media_local_path);
        }
        return null;
    }

    /**
     * Get target group names.
     */
    public function getTargetGroupNamesAttribute(): array
    {
        if (empty($this->target_group_ids)) return [];

        return TelegramGroup::whereIn('id', $this->target_group_ids)
            ->pluck('group_name')
            ->toArray();
    }
}