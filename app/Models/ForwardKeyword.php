<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Channel;

class ForwardKeyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_bot_id',
        'keyword',
        'target_group_ids',
        'target_channel_ids',
        'topic_mappings',
        'is_active',
    ];

    protected $casts = [
        'target_group_ids' => 'array',
        'target_channel_ids' => 'array',
        'topic_mappings' => 'array',
        'is_active' => 'boolean',
    ];

    public function telegramBot()
    {
        return $this->belongsTo(TelegramBot::class);
    }

    /**
     * Get target groups (all).
     */
    public function getTargetGroups()
    {
        return TelegramGroup::whereIn('id', $this->target_group_ids ?? [])->get();
    }

    /**
     * Get target groups filtered by topic name.
     * If topicName is provided, only return groups that have a matching topic.
     * If no topicName, return all target groups (without topic filter).
     */
    public function getTargetGroupsForTopic(?string $topicName = null)
    {
        $groups = $this->getTargetGroups();

        if (!$topicName) {
            return $groups;
        }

        $mappings = $this->topic_mappings ?? [];

        // Find groups that have the topic mapped
        $matchedGroupIds = [];
        foreach ($mappings as $mapping) {
            if (strcasecmp($mapping['topic_name'] ?? '', $topicName) === 0) {
                $matchedGroupIds[] = $mapping['group_id'];
            }
        }

        if (empty($matchedGroupIds)) {
            // No mappings found — forward to all groups but try to find a topic with that name
            return $groups->map(function ($group) use ($topicName) {
                // Check if this group has a topic with the given name
                $topicGroup = TelegramGroup::where('telegram_bot_id', $group->telegram_bot_id)
                    ->where('group_chat_id', $group->group_chat_id)
                    ->where('topic_name', $topicName)
                    ->first();

                if ($topicGroup) {
                    return $topicGroup;
                }
                return $group;
            });
        }

        return TelegramGroup::whereIn('id', $matchedGroupIds)->get();
    }

    /**
     * Get available topic names for this keyword's target groups.
     */
    public function getAvailableTopics()
    {
        $groupIds = $this->target_group_ids ?? [];

        // Get the chat IDs of target groups
        $chatIds = TelegramGroup::whereIn('id', $groupIds)->pluck('group_chat_id')->unique();

        // Find all topic entries for those chat IDs
        return TelegramGroup::whereIn('group_chat_id', $chatIds)
            ->whereNotNull('message_thread_id')
            ->where('is_active', true)
            ->get();
    }

    public function getTargetChannels(?int $botId = null)
    {
        $query = Channel::whereIn('id', $this->target_channel_ids ?? []);

        if ($botId !== null) {
            $query->where('bot_id', $botId);
        }

        return $query->get();
    }
}