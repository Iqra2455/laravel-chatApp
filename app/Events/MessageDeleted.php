<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MessageDeleted implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $messageId;
    public $toId;

    public function __construct($messageId, $toId)
    {
        $this->messageId = $messageId;
        $this->toId = $toId;
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('chat.' . $this->toId);
    }
}
