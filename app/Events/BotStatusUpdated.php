<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BotStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $userId,
        public int $bot_id,
        public string $status,
        public string $name
    ) {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('bots.' . $this->userId);
    }

    public function broadcastAs(): string
    {
        return 'BotStatusUpdated';
    }
}
