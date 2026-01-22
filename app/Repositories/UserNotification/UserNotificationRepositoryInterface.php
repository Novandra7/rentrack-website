<?php

namespace App\Repositories\UserNotification;
use Illuminate\Http\Request;

interface UserNotificationRepositoryInterface
{
    public function fetchNotification($userId, $page, $lastDate);
}
