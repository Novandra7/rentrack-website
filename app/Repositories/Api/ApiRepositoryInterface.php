<?php

namespace App\Repositories\Api;

use Illuminate\Http\Request;

interface ApiRepositoryInterface
{
    public function validateUser(Request $request): ?array;
    public function signOut(Request $request);
}
