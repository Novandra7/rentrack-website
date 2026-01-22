<?php

namespace App\Repositories\Auth;
use Illuminate\Http\Request;

interface AuthRepositoryInterface
{
    public function validateUser(Request $credentials): ?array;
    public function signOut(Request $request);
}
