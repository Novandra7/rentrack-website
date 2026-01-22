<?php

namespace App\Repositories\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthRepository implements AuthRepositoryInterface
{
    public function validateUser(Request $request): ?array
    {
        try {
            // dd($request->all());

            $credentials = $request->only('username', 'password');

            if (Auth::attempt($credentials, $request->isRemember)) {

                $request->user()->last_login = date('Y-m-d H:i:s');
                $request->user()->save();

                // Generate token using Sanctum
                $token = $request->user()->createToken('api_token')->plainTextToken;

                $request->session()->regenerate();

                // Return user data and token as an array
                return [
                    'user' => $request->user(),
                    'token' => $token
                ];
            } else {
                throw ValidationException::withMessages([
                    'username' => ['The provided credentials are incorrect.'],
                ]);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
            throw new Exception("An error occurred during user validation.");
        }
    }

    public function signOut(Request $request)
    {
        try {
            if ($request->is('api/*')) {
                // Request API
                auth()->user()->currentAccessToken()->delete();
            } else {
                // Request Web
                Auth::logout();
                $request->session()->invalidate();

                return redirect('/');
            }
        } catch (Exception $e) {
            throw new Exception("An error occurred during sign out.");
        }
    }
}
