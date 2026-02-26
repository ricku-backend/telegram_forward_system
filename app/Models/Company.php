<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($company) {
            if (empty($company->slug)) {
                $company->slug = Str::slug($company->name);
            }
        });
    }

    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function telegramBots()
    {
        return $this->hasMany(TelegramBot::class);
    }

    public function reminderBots()
    {
        return $this->hasMany(ReminderBot::class);
    }

    public function aiBots()
    {
        return $this->hasMany(AiBot::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->active()
            ->latest('created_at');
    }

    public function currentPlan(): ?SubscriptionPlan
    {
        $sub = $this->activeSubscription;
        return $sub?->plan;
    }

    public function notificationSettings()
    {
        return $this->hasOne(NotificationSetting::class);
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    /**
     * Get or create notification settings for this company.
     */
    public function getNotificationSettings(): NotificationSetting
    {
        return NotificationSetting::forCompany($this->id);
    }
}