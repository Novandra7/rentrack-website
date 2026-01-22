<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Auth\AuthRepositoryInterface;
use App\Models\User;
use App\Models\Master\Users;
use Throwable;

class AuthController extends Controller
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function verify(Request $request){

        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(null, $validator->errors()->all(), 400);
        }

        try {
            $data = $this->authRepository->validateUser($request);

            // dd($data);

            return $this->successResponse('User Authenticated', $data);

        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function signOut(Request $request){
        try {
            return $this->authRepository->signOut($request);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'Fail to sign out', 500);
        }
    }
}
