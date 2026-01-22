<?php

namespace App\Repositories\User;
use Illuminate\Http\Request;

interface UserRepositoryInterface
{
    public function createUser(Request $request);
    public function getUser(Request $request);
    public function findUserById($id);
    public function updateUser(Request $request);
    public function deleteUser(Request $request);
}
