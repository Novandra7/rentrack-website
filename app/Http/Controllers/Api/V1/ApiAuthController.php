<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Api\ApiRepositoryInterface;
use Throwable;

class ApiAuthController extends Controller
{
    protected $apiRepository;

    public function __construct(ApiRepositoryInterface $apiRepository)
    {
        $this->apiRepository = $apiRepository;
    }

    public function verify(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(null, $validator->errors()->all(), 400);
        }

        try {
            $data = $this->apiRepository->validateUser($request);
            return $this->successResponse('User Authenticated', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function signOut(Request $request)
    {
        try {
            $this->apiRepository->signOut($request);

            return $this->successResponse('Sign out successfully');
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'Fail to sign out', 500);
        }
    }
}
