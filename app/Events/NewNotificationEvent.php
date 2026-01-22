<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewNotificationEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $title;
    public string $body;
    public array $fcmToken;
    public string $rentalId;

    public function __construct($title, $body, $rentalId)
    {
        $this->title = $title;
        $this->body = $body;
        $this->fcmToken = User::pluck('fcm_token')->toArray();
        $this->rentalId = $rentalId;
    }
}
