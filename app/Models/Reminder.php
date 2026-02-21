<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'reminder_bot_id',
        'created_by',
        'reminder_group_id',
        'target_group_chat_id',
        'target_thread_id',
        'customer_name',
        'telegram_username',
        'telegram_user_id',
        'profile_photo_url',
        'subject',
        'message',
        'type',
        'priority',
        'expires_at',
        'remind_days_before',
        'send_on_expiry',
        'days_sent',
        'status',
        'is_recurring',
        'last_sent_at',
        'renewed_at',
        'original_expires_at',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'expires_at' => 'date',
        'original_expires_at' => 'date',
        'last_sent_at' => 'datetime',
        'renewed_at' => 'datetime',
        'remind_days_before' => 'array',
        'days_sent' => 'array',
        'send_on_expiry' => 'boolean',
        'is_recurring' => 'boolean',
        'metadata' => 'array',
    ];

    // ─── Relationships ───

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function reminderBot()
    {
        return $this->belongsTo(ReminderBot::class);
    }

    public function reminderGroup()
    {
        return $this->belongsTo(ReminderGroup::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs()
    {
        return $this->hasMany(ReminderLog::class);
    }

    /**
     * Relationship to the detected chat entry for this user+bot combo.
     * This gives us the latest Telegram profile photo.
     */
    public function detectedChat()
    {
        return $this->hasOne(ReminderDetectedChat::class, 'chat_id', 'telegram_user_id')
            ->where('reminder_bot_id', $this->reminder_bot_id)
            ->where('chat_type', 'private');
    }

    // ─── Scopes ───

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    // ─── Accessors ───

    /**
     * Resolve the best profile photo URL available.
     * Priority: detected chat (latest from Telegram) → reminder's own stored URL → null
     */
    public function getResolvedProfilePhotoUrlAttribute(): ?string
    {
        // 1. Try to get the latest photo from the detected chat (fetched via webhook)
        $detected = ReminderDetectedChat::where('reminder_bot_id', $this->reminder_bot_id)
            ->where('chat_id', $this->telegram_user_id)
            ->where('chat_type', 'private')
            ->first();

        if ($detected && $detected->profile_photo_url) {
            if (str_starts_with($detected->profile_photo_url, 'http')) {
                return $detected->profile_photo_url;
            }
            return Storage::disk('public')->url($detected->profile_photo_url);
        }

        // 2. Fallback to the reminder's own stored profile_photo_url
        if ($this->profile_photo_url) {
            if (str_starts_with($this->profile_photo_url, 'http')) {
                return $this->profile_photo_url;
            }
            return Storage::disk('public')->url($this->profile_photo_url);
        }

        return null;
    }

    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expires_at) return null;
        return (int) now()->startOfDay()->diffInDays($this->expires_at, false);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'active'    => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => 'Active'],
            'paused'    => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => 'Paused'],
            'completed' => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => 'Completed'],
            'cancelled' => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => 'Cancelled'],
            'renewed'   => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/15', 'text' => 'text-emerald-700 dark:text-emerald-400', 'label' => 'Renewed'],
            default     => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->status)],
        };
    }

    public function getPriorityBadgeAttribute(): array
    {
        return match ($this->priority) {
            'urgent' => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => '🔴 Urgent'],
            'high'   => ['bg' => 'bg-orange-100 dark:bg-orange-500/15', 'text' => 'text-orange-700 dark:text-orange-400', 'label' => '🟠 High'],
            'normal' => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => '🟢 Normal'],
            'low'    => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => '🔵 Low'],
            default  => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->priority)],
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'subscription' => '📋 Subscription',
            'expiry'       => '⏰ Expiry',
            'payment'      => '💰 Payment',
            'custom'       => '✏️ Custom',
            'general'      => '📢 General',
            default        => ucfirst($this->type),
        };
    }

    /**
     * Build the mention text for sending in group.
     */
    public function getMentionTextAttribute(): string
    {
        if ($this->telegram_username) {
            return '@' . $this->telegram_username;
        }
        // Fallback: use HTML mention with user_id
        return '<a href="tg://user?id=' . $this->telegram_user_id . '">' . e($this->customer_name) . '</a>';
    }

    /**
     * Build the full message to send in group.
     */
    public function buildGroupMessage(): string
    {
        $mention = $this->telegram_username
            ? '@' . $this->telegram_username
            : $this->customer_name;

        $emoji = match ($this->priority) {
            'urgent' => '🚨',
            'high'   => '⚠️',
            default  => '🔔',
        };

        $msg = "{$emoji} *Reminder for {$mention}*\n\n";
        $msg .= "📌 *{$this->subject}*\n";
        $msg .= $this->message;

        if ($this->expires_at) {
            $daysLeft = $this->days_until_expiry;
            if ($daysLeft !== null && $daysLeft > 0) {
                $msg .= "\n\n⏰ Expires in *{$daysLeft} day(s)* ({$this->expires_at->format('M d, Y')})";
            } elseif ($daysLeft === 0) {
                $msg .= "\n\n🔴 *Expires TODAY!* ({$this->expires_at->format('M d, Y')})";
            } elseif ($daysLeft !== null) {
                $msg .= "\n\n❌ *Expired " . abs($daysLeft) . " day(s) ago* ({$this->expires_at->format('M d, Y')})";
            }
        }

        return $msg;
    }
}