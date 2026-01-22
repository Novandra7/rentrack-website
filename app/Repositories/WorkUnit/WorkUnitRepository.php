<?php

namespace App\Repositories\WorkUnit;

use App\Repositories\WorkUnit\WorkUnitRepositoryInterface;
use App\Models\Master\WorkUnit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use Exception;

use DB;
use Genie;

class WorkUnitRepository implements WorkUnitRepositoryInterface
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

    public function getWorkUnit(Request $request)
    {
        try {
            $query = WorkUnit::withPerformer();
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

    public function findWorkUnitById($id)
    {
        try {
            $data = WorkUnit::active()->where('id', $id)->first();

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createWorkUnit(Request $request)
    {
        DB::beginTransaction();
        try {

            $WorkUnit = WorkUnit::create([
                'work_unit_name' => $request->work_unit_name,
                'work_unit_code' => $request->work_unit_code,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateWorkUnit(Request $request)
    {
        DB::beginTransaction();
        try {

            $WorkUnit = WorkUnit::find($request->id);

            if (!$WorkUnit) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $WorkUnit->update([
                'work_unit_name' => $request->work_unit_name,
                'work_unit_code' => $request->work_unit_code,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteWorkUnit(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            WorkUnit::whereIn('id', $id)->get()->map(fn ($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

}
