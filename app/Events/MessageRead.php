<?php
namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageRead implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $messageId;
    public $toId;
    public $fromId;

    public function __construct($messageId, $toId, $fromId)
    {
        $this->messageId = $messageId;
        $this->toId = $toId;
        $this->fromId = $fromId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->fromId);
    }

    public function broadcastAs()
    {
        return 'message.read';
    }
}
