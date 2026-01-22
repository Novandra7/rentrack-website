<?php

namespace App\Repositories\Api;

use App\Events\NewNotificationEvent;
use App\Models\Api;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Http\Request;

class ApiRepository implements ApiRepositoryInterface
{
    public function validateUser(Request $request): ?array
    {
        try {
            $user = User::withRelations('workunit')
                ->where('username', $request->username)
                ->first();
            if (!$user || !Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'username' => ['The provided credentials are incorrect.'],
                ]);
            }

            $token = $user->createToken('mobile_token')->plainTextToken;
            return [
                'success' => true,
                'user' => $user,
                'token' => $token
            ];
        } catch (ValidationException $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function signOut(Request $request) {}
}
