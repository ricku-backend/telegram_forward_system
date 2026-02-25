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
        'source',
        'subscription_plan_id',
        'plan_months',
        'plan_price',
        'is_trial',
        'trial_ends_at',
        'auto_renew',
        'payment_status',
        'payment_confirmed_at',
        'payment_reference',
        'payment_config',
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
        'trial_ends_at' => 'date',
        'payment_confirmed_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'renewed_at' => 'datetime',
        'remind_days_before' => 'array',
        'days_sent' => 'array',
        'send_on_expiry' => 'boolean',
        'is_recurring' => 'boolean',
        'is_trial' => 'boolean',
        'auto_renew' => 'boolean',
        'plan_months' => 'integer',
        'payment_config' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Default button/payment config — every key is guaranteed.
     */
    public const DEFAULT_PAYMENT_SETTINGS = [
        'show_pay_button' => true,
        'show_support_button' => false,
        'show_details_button' => false,
        'show_call_button' => false,
        'show_email_button' => false,
        'show_telegram_button' => false,
        'pay_button_text' => '💳 Pay Now',
        'support_button_text' => '📞 Contact Support',
        'details_button_text' => '📋 View Details',
        'call_button_text' => '📱 Call Us',
        'email_button_text' => '📧 Send Email',
        'telegram_button_text' => '✈️ Telegram',
        'payment_currency' => 'USD',
        'payment_amount' => null,
        'payment_methods' => '',
        'payment_instructions' => '',
        'support_telegram' => '',
        'support_email' => '',
        'support_phone' => '',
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

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function logs()
    {
        return $this->hasMany(ReminderLog::class);
    }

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

    public function scopeTrial($query)
    {
        return $query->where('is_trial', true);
    }

    public function scopeForwardPlan($query)
    {
        return $query->where('source', 'forward_plan');
    }

    // ─── Accessors ───

    /**
     * Merge stored payment_config with defaults so every key is guaranteed.
     * This is what the Blade views use: $reminder->payment_settings
     */
    public function getPaymentSettingsAttribute(): array
    {
        return array_merge(
            self::DEFAULT_PAYMENT_SETTINGS,
            $this->payment_config ?? []
        );
    }

    public function getResolvedProfilePhotoUrlAttribute(): ?string
    {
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
            'active'        => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => 'Active'],
            'paused'        => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => 'Paused'],
            'completed'     => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => 'Completed'],
            'cancelled'     => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => 'Cancelled'],
            'renewed'       => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/15', 'text' => 'text-emerald-700 dark:text-emerald-400', 'label' => 'Renewed'],
            'trial_expired' => ['bg' => 'bg-orange-100 dark:bg-orange-500/15', 'text' => 'text-orange-700 dark:text-orange-400', 'label' => 'Trial Expired'],
            default         => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->status)],
        };
    }

    public function getPaymentStatusBadgeAttribute(): array
    {
        return match ($this->payment_status) {
            'pending'   => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => '⏳ Pending'],
            'confirmed' => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => '✅ Confirmed'],
            'failed'    => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => '❌ Failed'],
            default     => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => '—'],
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
            'subscription'  => '📋 Subscription',
            'expiry'        => '⏰ Expiry',
            'payment'       => '💰 Payment',
            'custom'        => '✏️ Custom',
            'general'       => '📢 General',
            'forward_plan'  => '🤖 Forward Plan',
            'trial'         => '🆓 Trial',
            default         => ucfirst($this->type),
        };
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'forward_plan' => '🤖 Forward Plan',
            'custom'       => '✏️ Custom',
            'manual'       => '📝 Manual',
            default        => ucfirst($this->source ?? 'manual'),
        };
    }

    public function getMentionTextAttribute(): string
    {
        if ($this->telegram_username) {
            return '@' . $this->telegram_username;
        }
        return '<a href="tg://user?id=' . $this->telegram_user_id . '">' . e($this->customer_name) . '</a>';
    }

    // ─── Message Builders ───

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

        if ($this->plan_price) {
            $pc = $this->payment_settings;
            $currency = $pc['payment_currency'] ?? 'USD';
            $msg .= "\n💰 Amount: *{$currency} " . number_format((float)$this->plan_price, 2) . "*";
        }

        if ($this->is_trial) {
            $msg .= "\n🆓 *Trial Plan*";
        }

        return $msg;
    }

    public function buildPaymentMessage(): string
    {
        $pc = $this->payment_settings;
        $mention = $this->telegram_username
            ? '@' . $this->telegram_username
            : $this->customer_name;

        $currency = $pc['payment_currency'] ?? 'USD';

        $msg = "💳 *Payment Information*\n\n";
        $msg .= "👤 Customer: {$mention}\n";
        $msg .= "📌 Subject: *{$this->subject}*\n";

        if ($this->plan_price) {
            $msg .= "💰 Amount: *{$currency} " . number_format((float)$this->plan_price, 2) . "*\n";
        }

        if ($this->expires_at) {
            $msg .= "📅 Expires: *{$this->expires_at->format('M d, Y')}*\n";
            $daysLeft = $this->days_until_expiry;
            if ($daysLeft !== null && $daysLeft < 0) {
                $msg .= "❌ Expired " . abs($daysLeft) . " day(s) ago\n";
            }
        }

        if (!empty($pc['payment_methods'])) {
            $msg .= "\n──────────────────\n";
            $msg .= "🏦 *Payment Methods:*\n";
            $msg .= $pc['payment_methods'] . "\n";
        }

        if (!empty($pc['payment_instructions'])) {
            $msg .= "\n──────────────────\n";
            $msg .= "💡 _{$pc['payment_instructions']}_";
        } else {
            $msg .= "\n──────────────────\n";
            $msg .= "💡 _After payment, please send your receipt/screenshot here._\n";
            $msg .= "_Our team will verify and renew your subscription._";
        }

        return $msg;
    }

    /**
     * Build Telegram inline keyboard from payment_config.
     *
     * ★ FIX: Telegram only supports http:// and https:// URLs for inline buttons.
     *   tel: and mailto: are NOT supported and cause BUTTON_URL_INVALID error.
     *   Call & Email buttons now use callback_data instead and the bot sends
     *   the contact info as a message reply.
     */
    public function buildInlineKeyboard(): ?array
    {
        $pc = $this->payment_settings;
        $rows = [];

        // Row 1: Pay + Support side by side
        $row1 = [];
        if ($pc['show_pay_button']) {
            $row1[] = [
                'text' => $pc['pay_button_text'] ?: '💳 Pay Now',
                'callback_data' => 'pay_' . $this->id,
            ];
        }
        if ($pc['show_support_button']) {
            // Support button: use URL if telegram username is available, otherwise callback
            if (!empty($pc['support_telegram'])) {
                $tg = ltrim($pc['support_telegram'], '@');
                $row1[] = [
                    'text' => $pc['support_button_text'] ?: '📞 Contact Support',
                    'url' => "https://t.me/{$tg}",
                ];
            } else {
                $row1[] = [
                    'text' => $pc['support_button_text'] ?: '📞 Contact Support',
                    'callback_data' => 'support_' . $this->id,
                ];
            }
        }
        if (!empty($row1)) $rows[] = $row1;

        // Row 2: Call + Email + Telegram
        // ★ FIX: tel: and mailto: URLs are NOT valid for Telegram inline buttons.
        //   Use callback_data instead — the bot will reply with contact info.
        $row2 = [];
        if ($pc['show_call_button'] && !empty($pc['support_phone'])) {
            $row2[] = [
                'text' => $pc['call_button_text'] ?: '📱 Call Us',
                'callback_data' => 'call_' . $this->id,
            ];
        }
        if ($pc['show_email_button'] && !empty($pc['support_email'])) {
            $row2[] = [
                'text' => $pc['email_button_text'] ?: '📧 Send Email',
                'callback_data' => 'email_' . $this->id,
            ];
        }
        if ($pc['show_telegram_button'] && !empty($pc['support_telegram'])) {
            $tg = ltrim($pc['support_telegram'], '@');
            $row2[] = [
                'text' => $pc['telegram_button_text'] ?: '✈️ Telegram',
                'url' => "https://t.me/{$tg}",
            ];
        }
        if (!empty($row2)) $rows[] = $row2;

        // Row 3: Details full width
        if ($pc['show_details_button']) {
            $rows[] = [[
                'text' => $pc['details_button_text'] ?: '📋 View Details',
                'callback_data' => 'details_' . $this->id,
            ]];
        }

        return !empty($rows) ? ['inline_keyboard' => $rows] : null;
    }

    /**
     * Auto-renew by plan_months.
     */
    public function autoRenew(): void
    {
        $months = (int) ($this->plan_months ?? 1);

        $baseDate = ($this->expires_at && $this->expires_at->isFuture())
            ? $this->expires_at
            : now();

        $this->update([
            'original_expires_at' => $this->expires_at,
            'expires_at' => $baseDate->copy()->addMonths($months),
            'renewed_at' => now(),
            'status' => 'active',
            'is_trial' => false,
            'days_sent' => null,
            'payment_status' => 'confirmed',
            'payment_confirmed_at' => now(),
        ]);
    }

    /**
     * Start 7-day trial.
     */
    public function startTrial(): void
    {
        $trialEnds = now()->addDays(7);
        $this->update([
            'is_trial' => true,
            'trial_ends_at' => $trialEnds,
            'expires_at' => $trialEnds,
            'status' => 'active',
        ]);
    }
}