<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('push-notification.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
