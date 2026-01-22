<?php

namespace App\Repositories\Permission;

use App\Helpers\ApiResponse;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Genie;
use Illuminate\Support\Facades\DB;

class PermissionRepository implements PermissionRepositoryInterface
{
    private static function generateButtonAct($status, $id)
    {
        $actionButton = [];
        if (Auth::user()->hasrole('superadmin')) {
            $actionButton[] = ['name' => 'Edit', 'action' => 'edit', 'icon' => 'edit', 'id' => $id];
            $actionButton[] = ['name' => 'Delete', 'action' => 'delete', 'icon' => 'close', 'id' => $id];
        }
        return $actionButton;
    }

    public function getData(Request $request)
    {
        try {
            $query = Permission::query();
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

    public function findData($id)
    {
        try {
            $data = Permission::findOrFail($id);
            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createData(Request $request)
    {
        DB::beginTransaction();
        try {
            Permission::create([
                'name' => $request->name,
                'description' => $request->description,
                'group' => $request->group,
            ]);
            DB::commit();
            return ApiResponse::sendResponse(null, "Success create permission");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
    public function updateData(Request $request)
    {
        DB::beginTransaction();
        try {
            $Permission = Permission::find($request->id);
            if (!$Permission) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }
            $Permission->update([
                'name' => $request->name,
                'description' => $request->description,
                'group' => $request->group,
            ]);
            DB::commit();
            return ApiResponse::sendResponse(null, "Success update permission");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteData(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);
            Permission::whereIn('id', $id)->get()->map(fn($row) => $row->delete());
            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete permission");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}