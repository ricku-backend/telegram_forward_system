<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'reminder_bot_id',
        'company_id',
        'group_name',
        'group_chat_id',
        'message_thread_id',
        'topic_name',
        'is_forum',
        'group_type',
        'is_active',
        'auto_detected',
        'last_activity_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_forum' => 'boolean',
        'auto_detected' => 'boolean',
        'last_activity_at' => 'datetime',
    ];

    public function reminderBot()
    {
        return $this->belongsTo(ReminderBot::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function getFullNameAttribute(): string
    {
        if ($this->topic_name) {
            return $this->group_name . ' → ' . $this->topic_name;
        }
        return $this->group_name;
    }

    public function isTopic(): bool
    {
        return !empty($this->message_thread_id);
    }
}