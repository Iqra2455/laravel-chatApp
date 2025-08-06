<?php 

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;



class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $from_id;
    public $to_id;

    public function __construct($message, $from_id, $to_id)
    {
        $this->message = $message;
        $this->from_id = $from_id;
        $this->to_id = $to_id;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->to_id);
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'from_id' => $this->from_id,
            'to_id' => $this->to_id,
        ];
        
    }

 

    public function broadcastAs()
    {
        return 'message.sent'; // 👈 یہ JS side پر event کا نام ہے
    }

}

