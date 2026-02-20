<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    use HasFactory;

    protected $table = 'app_notifications';

    protected $fillable = [
        'company_id',
        'user_id',
        'type',
        'title',
        'body',
        'data',
        'icon',
        'action_url',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ──────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhereNull('user_id');
        });
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // ──────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────

    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getIconSvgAttribute(): string
    {
        return match ($this->type) {
            'smtp'      => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'scheduled' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'reminder'  => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
            'ai_bot'    => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
            'system'    => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            default     => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'smtp'      => 'text-blue-500',
            'scheduled' => 'text-green-500',
            'reminder'  => 'text-amber-500',
            'ai_bot'    => 'text-purple-500',
            'system'    => 'text-gray-500',
            default     => 'text-gray-500',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'smtp'      => 'Email',
            'scheduled' => 'Scheduled',
            'reminder'  => 'Reminder',
            'ai_bot'    => 'AI Bot',
            'system'    => 'System',
            default     => 'Notification',
        };
    }

    // ──────────────────────────────────────
    // Factory Methods
    // ──────────────────────────────────────

    /**
     * Create a notification for a company (visible to all company users).
     */
    public static function notifyCompany(int $companyId, string $type, string $title, string $body, ?string $actionUrl = null, ?array $data = null): static
    {
        return static::create([
            'company_id' => $companyId,
            'user_id'    => null,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'action_url' => $actionUrl,
            'data'       => $data,
        ]);
    }

    /**
     * Create a notification for a specific user.
     */
    public static function notifyUser(int $userId, string $type, string $title, string $body, ?string $actionUrl = null, ?array $data = null, ?int $companyId = null): static
    {
        return static::create([
            'company_id' => $companyId,
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'action_url' => $actionUrl,
            'data'       => $data,
        ]);
    }

    /**
     * Create a notification for super admin (no company).
     */
    public static function notifyAdmin(string $type, string $title, string $body, ?string $actionUrl = null, ?array $data = null): static
    {
        return static::create([
            'company_id' => null,
            'user_id'    => null,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'action_url' => $actionUrl,
            'data'       => $data,
        ]);
    }
}