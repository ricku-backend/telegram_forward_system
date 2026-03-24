<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageForwarded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $userId,
        public int $bot_id,
        public string $from_group,
        public string $to_group,
        public string $message_preview,
        public string $timestamp
    ) {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('forward.' . $this->userId);
    }

    public function broadcastAs(): string
    {
        return 'MessageForwarded';
    }
}
