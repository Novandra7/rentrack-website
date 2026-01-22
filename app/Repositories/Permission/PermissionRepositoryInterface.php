<?php

namespace App\Repositories\Permission;

use Illuminate\Http\Request;

interface PermissionRepositoryInterface
{
    public function getData(Request $request);
    public function createData(Request $request);
    public function findData($id);
    public function updateData(Request $request);
    public function deleteData(Request $request);

}