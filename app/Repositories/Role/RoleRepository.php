<?php

namespace App\Repositories\Role;

use App\Helpers\ApiResponse;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Genie;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;


class RoleRepository implements RoleRepositoryInterface
{
    private static function generateButtonAct($status, $id)
    {
        $actionButton = [];
        if (Auth::user()->hasRole('superadmin')) {
            $actionButton[] = ['name' => 'Edit', 'action' => 'edit', 'icon' => 'edit', 'id' => $id];
            $actionButton[] = ['name' => 'Delete', 'action' => 'delete', 'icon' => 'close', 'id' => $id];
        }
        return $actionButton;
    }

    public function getData(Request $request)
    {
        try {
            $query = Role::query();
            $dxData = Genie::dxData($query, $request, [], [], ['created_at' => 'desc']);
            $no = $request->skip ?? 0;
            $tempData = collect($dxData['data'])->map(function ($row, $index) {
                if (isset($request->generateButtonAct)) {
                    if ($request->generateButtonAct) {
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

    public function fetchRoleAndPermissionList(Request $request)
    {
        try {
            $role = Role::orderBy('name', 'asc')->get();
            $permission = Permission::orderBy('group', 'asc')->get();
            $permissionNormalize = [];

            $groupTemp = '';
            foreach ($permission as $key => $item) {
                $keyGroup = Str::snake($item->group);
                if($groupTemp != $keyGroup) {
                    $groupTemp = $keyGroup;
                    $permissionNormalize[] = [
                        'group' => $keyGroup,
                        'permissions' => [
                            [
                                'id' => $item->id,
                                'name' => $item->name,
                                'description' => $item->description,
                            ]
                        ]
                    ];
                } else {
                    $index = array_search($keyGroup, array_column($permissionNormalize, 'group'));
                    $permissionNormalize[$index]['permissions'][] = [
                        'id' => $item->id,
                        'name' => $item->name,
                        'description' => $item->description,
                    ];
                }
            }
            $result = ['role' => $role, 'permission' => $permissionNormalize];
            return ApiResponse::sendResponse($result, "Success fetch data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function findData($id)
    {
        try {
            $data = Role::active()->where('id', $id)->first();
            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function findRolePermission($id)
    {
        try {
            $role = Role::findOrFail($id);
            $permissionIds = $role->permissions->pluck('id')->toArray();
            $result = ['role' => $role, 'permission' => $permissionIds];
            return ApiResponse::sendResponse($result, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createData(Request $request)
    {
        DB::beginTransaction();
        try {
            Role::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);
            DB::commit();
            return ApiResponse::sendResponse(null, "Success create role");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateData(Request $request)
    {
        DB::beginTransaction();
        try {
            $Role = Role::find($request->id);
            if (!$Role) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }
            $Role->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);
            DB::commit();
            return ApiResponse::sendResponse(null, "Success update role");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function assignPermission(Request $request)
    {
        DB::beginTransaction();
        try {
            $Role = Role::find($request->id);
            if (!$Role) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }
            $Role->syncPermissions($request->permission);
            DB::commit();
            return ApiResponse::sendResponse(null, "Success update role");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteData(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);
            Role::whereIn('id', $id)->get()->map(fn($row) => $row->delete());
            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete role");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}
