<?php

namespace App\Services;

use App\Events\NewAuditLog;
use App\Models\AppNotification;
use App\Models\Company;
use App\Models\NotificationSetting;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send a notification to a company, respecting their settings.
     */
    public static function notifyCompany(
        int $companyId,
        string $type,
        string $title,
        string $body,
        ?string $actionUrl = null,
        ?array $data = null,
        bool $sendEmail = false,
        ?string $emailSubject = null,
    ): ?AppNotification {
        $settings = NotificationSetting::forCompany($companyId);

        if (!$settings->isEnabled($type)) {
            return null;
        }

        $notification = AppNotification::notifyCompany($companyId, $type, $title, $body, $actionUrl, $data);

        // Audit log
        self::auditNotification($notification, $companyId);

        // Send email if smtp notifications are enabled and requested
        if ($sendEmail && $settings->smtp_notifications && SiteSetting::isSmtpConfigured()) {
            self::sendEmailToCompany($companyId, $emailSubject ?? $title, $body);
        }

        return $notification;
    }

    /**
     * Send a notification to super admin (no company restriction).
     */
    public static function notifyAdmin(
        string $type,
        string $title,
        string $body,
        ?string $actionUrl = null,
        ?array $data = null,
    ): AppNotification {
        $notification = AppNotification::notifyAdmin($type, $title, $body, $actionUrl, $data);
        self::auditNotification($notification, null);
        return $notification;
    }

    /**
     * Get unread count for a user.
     */
    public static function unreadCount(User $user): int
    {
        $query = AppNotification::unread();

        if ($user->isSuperAdmin()) {
            // Super admin sees admin-level notifications (company_id = null)
            $query->whereNull('company_id');
        } elseif ($user->company_id) {
            $query->where('company_id', $user->company_id)
                  ->where(function ($q) use ($user) {
                      $q->whereNull('user_id')->orWhere('user_id', $user->id);
                  });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query->count();
    }

    /**
     * Get notifications for a user (paginated-style limit).
     */
    public static function forUser(User $user, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        $query = AppNotification::query();

        if ($user->isSuperAdmin()) {
            $query->whereNull('company_id');
        } elseif ($user->company_id) {
            $query->where('company_id', $user->company_id)
                  ->where(function ($q) use ($user) {
                      $q->whereNull('user_id')->orWhere('user_id', $user->id);
                  });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query->latest()->limit($limit)->get();
    }

    /**
     * Mark all notifications as read for a user.
     */
    public static function markAllRead(User $user): int
    {
        $query = AppNotification::unread();

        if ($user->isSuperAdmin()) {
            $query->whereNull('company_id');
        } elseif ($user->company_id) {
            $query->where('company_id', $user->company_id)
                  ->where(function ($q) use ($user) {
                      $q->whereNull('user_id')->orWhere('user_id', $user->id);
                  });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query->update(['is_read' => true, 'read_at' => now()]);
    }

    /**
     * Clear (delete) all notifications for a user.
     */
    public static function clearAll(User $user): int
    {
        $query = AppNotification::query();

        if ($user->isSuperAdmin()) {
            $query->whereNull('company_id');
        } elseif ($user->company_id) {
            $query->where('company_id', $user->company_id)
                  ->where(function ($q) use ($user) {
                      $q->whereNull('user_id')->orWhere('user_id', $user->id);
                  });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query->delete();
    }

    /**
     * Clear notifications of a specific type for a user.
     */
    public static function clearByType(User $user, string $type): int
    {
        $query = AppNotification::ofType($type);

        if ($user->isSuperAdmin()) {
            $query->whereNull('company_id');
        } elseif ($user->company_id) {
            $query->where('company_id', $user->company_id)
                  ->where(function ($q) use ($user) {
                      $q->whereNull('user_id')->orWhere('user_id', $user->id);
                  });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query->delete();
    }

    // ──────────────────────────────────────
    // Private Helpers
    // ──────────────────────────────────────

    private static function auditNotification(AppNotification $notification, ?int $companyId): void
    {
        try {
            \App\Models\ForwardAuditLog::create([
                'telegram_bot_id' => 0, // system event — no bot
                'keyword_used'    => 'NOTIFICATION:' . $notification->type,
                'from_user_id'    => 0,
                'from_username'   => 'system',
                'from_chat_id'    => $companyId ?? 0,
                'message_id'      => $notification->id,
                'message_type'    => 'notification',
                'message_content' => $notification->title . ' — ' . $notification->body,
                'to_group_ids'    => [],
                'forwarded_at'    => now(),
            ]);

            $recipients = User::query()
                ->where(function ($query) use ($companyId) {
                    if ($companyId) {
                        $query->where('company_id', $companyId)
                            ->orWhere('role', 'super_admin');
                    } else {
                        $query->where('role', 'super_admin');
                    }
                })
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            foreach ($recipients as $recipientUserId) {
                event(new NewAuditLog(
                    userId: $recipientUserId,
                    type: (string) $notification->type,
                    description: (string) ($notification->title . ' — ' . $notification->body),
                    created_at: now()->toDateTimeString(),
                ));
            }
        } catch (\Exception $e) {
            Log::warning('Failed to audit notification: ' . $e->getMessage());
        }
    }

    private static function sendEmailToCompany(int $companyId, string $subject, string $body): void
    {
        try {
            // Configure SMTP from site settings
            self::configureDynamicSmtp();

            $company = Company::with('users')->find($companyId);
            if (!$company) return;

            // Send to company admin(s)
            $admins = $company->users()->whereIn('role', ['company_admin', 'super_admin'])->get();

            foreach ($admins as $admin) {
                Mail::raw($body, function ($message) use ($admin, $subject) {
                    $message->to($admin->email)
                            ->subject($subject);
                });
            }
        } catch (\Exception $e) {
            Log::error('Failed to send notification email: ' . $e->getMessage());
        }
    }

    private static function configureDynamicSmtp(): void
    {
        if (!SiteSetting::isSmtpConfigured()) return;

        config([
            'mail.mailers.smtp.host'       => SiteSetting::get('mail_host', 'smtp.gmail.com'),
            'mail.mailers.smtp.port'       => SiteSetting::get('mail_port', 587),
            'mail.mailers.smtp.username'   => SiteSetting::get('mail_username', ''),
            'mail.mailers.smtp.password'   => SiteSetting::smtpPassword(),
            'mail.mailers.smtp.encryption' => SiteSetting::get('mail_encryption', 'tls'),
            'mail.from.address'            => SiteSetting::get('mail_from_address', ''),
            'mail.from.name'               => SiteSetting::get('mail_from_name', config('app.name')),
        ]);
    }
}