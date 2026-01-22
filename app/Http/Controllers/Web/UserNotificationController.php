<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\UserNotification\UserNotificationRepositoryInterface;
use App\Helpers\ApiResponse;

class UserNotificationController extends Controller
{
    protected $userNotificationRepository;

    public function __construct(UserNotificationRepositoryInterface $userNotificationRepository)
    {
        $this->userNotificationRepository = $userNotificationRepository;
    }

    public function index(Request $request) {

        $validator = Validator::make([
            'userId' => $request->route('userId'),
            'page' => $request->route('page')
        ], [
            'userId' => 'required',
            'page' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        $userId = e($request->userId);
        $page = intval($request->page);
        $lastDate = isset($request->lastDate) ? $request->lastDate : null;

        return $this->userNotificationRepository->fetchNotification($userId, $page, $lastDate);
    }
}
