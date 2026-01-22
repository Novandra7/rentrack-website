<?php

namespace App\Repositories\User;

use App\Repositories\User\UserRepositoryInterface;
use App\Models\Master\Users;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;
use App\Models\Role;
use App\Models\Permission;

use Exception;

use DB;
use Genie;

class UserRepository implements UserRepositoryInterface
{
    private static function generateButtonAct($status, $id)
    {
        $actionButton = [];
        if (Auth::user()->can('add articles')) {
            $actionButton[] = ['name' => 'Edit', 'action' => 'edit', 'icon' => 'edit', 'id' => $id];
            $actionButton[] = ['name' => 'Delete', 'action' => 'delete', 'icon' => 'close', 'id' => $id];
        }

        return $actionButton;
    }

    public function getUser(Request $request)
    {
        try {
            $query = User::with(['workunit', 'roles' => function($q){
                $q->select('id', 'name');
            }])->withPerformer();
            $query = isset($request->onlyActive) ? ($request->onlyActive ? $query->active() : $query) : $query->active();

            $dxData = Genie::dxData($query, $request, [], [], ['created_at' => 'desc']);

            $no = $request->skip ?? 0;
            $tempData = collect($dxData['data'])->map(function ($row, $index) {
                if (isset($request->generateButtonAct)){
                    if($request->generateButtonAct){
                        $row->aksi = self::generateButtonAct("", $row->id);
                    }
                } else {
                    $row->aksi = self::generateButtonAct("", $row->id);
                }

                return $row;
            });

            $result = ['data' => $tempData, 'summary' => $dxData['summary'], 'totalCount' => $dxData['totalCount']];
            return ApiResponse::sendResponse($result, "Success fetch data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function findUserById($id)
    {
        try {
            $data = User::with(['workunit', 'roles.permissions', 'permissions'])->find($id);

            if(!$data){
                return ApiResponse::sendResponse(null, "No Data found", 404);
            }

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createUser(Request $request)
    {
        DB::beginTransaction();
        try {

            $User = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'email' => $request->email,
                'work_unit_id' => $request->work_unit_id,
            ]);

            $role = Role::find($request->role_id);
            if(!$role){
                return ApiResponse::sendResponse(null, "No Data found", 404);
            }

            $User->assignRole($role);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateUser(Request $request)
    {
        DB::beginTransaction();
        try {

            $User = User::find($request->id);

            if (!$User) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $updateData = [
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'work_unit_id' => $request->work_unit_id,
            ];

            if(trim($request->password)){
                $updateData['password'] = Hash::make($request->password);
            }

            $User->update($updateData);

            $role = Role::find($request->role_id);
            if(!$role){
                return ApiResponse::sendResponse(null, "No Data found", 404);
            }

            $User->assignRole($role);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteUser(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            User::whereIn('id', $id)->get()->map(fn ($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

}
