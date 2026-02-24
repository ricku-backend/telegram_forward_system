<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $table = 'notification_settings';

    protected $fillable = [
        'company_id',
        'notifications_enabled',
        'smtp_notifications',
        'schedule_notifications',
        'reminder_notifications',
        'ai_bot_notifications',
    ];

    protected $casts = [
        'notifications_enabled'   => 'boolean',
        'smtp_notifications'      => 'boolean',
        'schedule_notifications'  => 'boolean',
        'reminder_notifications'  => 'boolean',
        'ai_bot_notifications'    => 'boolean',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // ──────────────────────────────────────
    // Static Helpers
    // ──────────────────────────────────────

    /**
     * Get settings for a company, or return defaults if none exist.
     */
    public static function forCompany(int $companyId): self
    {
        $settings = static::where('company_id', $companyId)->first();

        if ($settings) {
            return $settings;
        }

        // Return a default (non-persisted) instance where everything is enabled
        $default = new static();
        $default->company_id = $companyId;
        $default->notifications_enabled = true;
        $default->smtp_notifications = true;
        $default->schedule_notifications = true;
        $default->reminder_notifications = true;
        $default->ai_bot_notifications = false;

        return $default;
    }

    /**
     * Check if a notification type is enabled.
     */
    public function isEnabled(string $type): bool
    {
        // Master toggle
        if (!$this->notifications_enabled) {
            return false;
        }

        return match ($type) {
            'smtp'      => $this->smtp_notifications,
            'scheduled' => $this->schedule_notifications,
            'reminder'  => $this->reminder_notifications,
            'ai_bot'    => $this->ai_bot_notifications,
            'system'    => true, // system notifications are always enabled
            default     => true,
        };
    }
}