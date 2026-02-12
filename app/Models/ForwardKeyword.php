<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForwardKeyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'keyword',
        'target_group_ids',
        'is_active',
    ];

    protected $casts = [
        'target_group_ids' => 'array',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    // Helper to get target groups
    public function getTargetGroups()
    {
        return TelegramGroup::whereIn('id', $this->target_group_ids ?? [])->get();
    }
}
