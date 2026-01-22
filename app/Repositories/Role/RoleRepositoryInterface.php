<?php

namespace App\Repositories\Role;

use Illuminate\Http\Request;

interface RoleRepositoryInterface
{
    public function getData(Request $request);
    public function fetchRoleAndPermissionList(Request $request);
    public function createData(Request $request);
    public function findData($id);
    public function findRolePermission($id);
    public function updateData(Request $request);
    public function assignPermission(Request $request);
    public function deleteData(Request $request);

}
