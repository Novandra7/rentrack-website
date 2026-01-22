<?php

namespace App\Repositories\UserNotification;

use App\Repositories\UserNotification\UserNotificationRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use App\Models\Master\FuelType;
use App\Models\User;
use App\Models\UserNotification;

use Exception;

use DB;
use Genie;
use DateTime;

class UserNotificationRepository implements UserNotificationRepositoryInterface
{

    public function fetchNotification($userId, $page, $lastDate)
    {
        try {

            $perPage = 10;
            $notifications = null;

            if($lastDate){
                $datetime = new DateTime($lastDate);

                $notifications = UserNotification::where('receiver', $userId)
                ->where('sent_at', '>', $datetime)
                ->orderBy('sent_at', 'desc')->get();
            } else {
                $notifications = UserNotification::where('receiver', $userId)->orderBy('sent_at', 'desc')->paginate($perPage, ['*'], 'page', $page);
            }


            return ApiResponse::sendResponse($notifications, "Success fetch data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}
