<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChannelMemberUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $userId,
        public int $channel_id,
        public string $channel_name,
        public int $member_count,
        public string $change_type
    ) {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('channels.' . $this->userId);
    }

    public function broadcastAs(): string
    {
        return 'ChannelMemberUpdated';
    }
}
