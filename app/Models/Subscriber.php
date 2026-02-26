<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'subscription_id',
        'plan_id',
        'customer_name',
        'email',
        'phone',
        'telegram_user_id',
        'telegram_username',
        'profile_photo_url',
        'status',
        'subscribed_at',
        'expires_at',
        'is_trial',
        'trial_ends_at',
        'reminder_id',
        'auto_reminder_created',
        'notify_via_email',
        'notify_via_notification',
        'notify_via_telegram',
        'reminder_days_before',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'subscribed_at'          => 'datetime',
        'expires_at'             => 'datetime',
        'trial_ends_at'          => 'datetime',
        'is_trial'               => 'boolean',
        'auto_reminder_created'  => 'boolean',
        'notify_via_email'       => 'boolean',
        'notify_via_notification'=> 'boolean',
        'notify_via_telegram'    => 'boolean',
        'metadata'               => 'array',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function reminder()
    {
        return $this->belongsTo(Reminder::class);
    }

    // ──────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeTrial($query)
    {
        return $query->where('is_trial', true);
    }

    public function scopeWithTelegramId($query)
    {
        return $query->whereNotNull('telegram_user_id')->where('telegram_user_id', '!=', '');
    }

    public function scopeWithoutTelegramId($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('telegram_user_id')->orWhere('telegram_user_id', '');
        });
    }

    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    // ──────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────

    public function getHasTelegramAttribute(): bool
    {
        return !empty($this->telegram_user_id);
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
            'expired'   => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => 'Expired'],
            'cancelled' => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => 'Cancelled'],
            'trial'     => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => 'Trial'],
            default     => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->status)],
        };
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->customer_name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->customer_name, 0, 1));
    }

    public function getReminderDaysArrayAttribute(): array
    {
        if (empty($this->reminder_days_before)) return [30, 14, 7, 3, 1];
        return array_map('intval', array_filter(explode(',', $this->reminder_days_before)));
    }

    /**
     * Get available notification channels for this subscriber.
     */
    public function getAvailableChannelsAttribute(): array
    {
        $channels = [];
        if ($this->notify_via_notification) $channels[] = 'notification';
        if ($this->notify_via_email && !empty($this->email)) $channels[] = 'email';
        if ($this->notify_via_telegram && !empty($this->telegram_user_id)) $channels[] = 'telegram';
        return $channels;
    }
}