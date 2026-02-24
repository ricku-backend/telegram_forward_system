<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'reminder_id',
        'reminder_bot_id',
        'action',
        'target_chat_id',
        'target_thread_id',
        'customer_name',
        'telegram_username',
        'message_sent',
        'error_message',
        'triggered_by',
        'triggered_by_user_id',
    ];

    public function reminder()
    {
        return $this->belongsTo(Reminder::class);
    }

    public function reminderBot()
    {
        return $this->belongsTo(ReminderBot::class);
    }

    public function triggeredByUser()
    {
        return $this->belongsTo(User::class, 'triggered_by_user_id');
    }

    public function getActionBadgeAttribute(): array
    {
        return match ($this->action) {
            'sent'              => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => '✅ Sent'],
            'instant_sent'      => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => '⚡ Instant'],
            'send_failed'       => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => '❌ Failed'],
            'renewed'           => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/15', 'text' => 'text-emerald-700 dark:text-emerald-400', 'label' => '🔄 Renewed'],
            'created'           => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => '➕ Created'],
            'trial_started'     => ['bg' => 'bg-purple-100 dark:bg-purple-500/15', 'text' => 'text-purple-700 dark:text-purple-400', 'label' => '🆓 Trial'],
            'payment_clicked'   => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => '💳 Pay Click'],
            'payment_confirmed' => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => '✅ Payment'],
            'payment_info_sent' => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => '💳 Info Sent'],
            default             => ['bg' => 'bg-gray-100 dark:bg-gray-500/15', 'text' => 'text-gray-700 dark:text-gray-400', 'label' => ucfirst($this->action)],
        };
    }
}