<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SentMessageEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data;
    public $room_uuid;
    
    public function __construct($uuid, $data)
    {
        $this->room_uuid = $uuid;
        $this->data      = $data;
    }

    public function broadcastOn(): PrivateChannel
    {
        // return new PrivateChannel('private.room.' . $this->room_uuid);
        return new PrivateChannel('room.' . $this->room_uuid);
    }

    public function broadcastAs(): string
    {
        return 'sentMessageSingle';
    }
}
