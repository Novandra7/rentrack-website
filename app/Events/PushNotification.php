<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PushNotification implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $channel;
    public $userIds;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct($channel, $userIds, $message)
    {
        $this->channel = $channel;
        $this->userIds = $userIds;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        if(is_array($this->userIds)){
            return collect($this->userIds)->map(function ($id) {
                return new PrivateChannel("push-notification.{$id}");
            })->toArray();
        } else {
            return [
                new PrivateChannel("push-notification.{$this->userIds}"),
            ];
        }
    }
}
