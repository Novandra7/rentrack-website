<?php

namespace App\Repositories\VehicleMerk;

use App\Repositories\VehicleMerk\VehicleMerkRepositoryInterface;
use App\Models\Master\VehicleMerk;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use Exception;

use DB;
use Genie;

class VehicleMerkRepository implements VehicleMerkRepositoryInterface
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

    public function getVehicleMerk(Request $request)
    {
        try {
            $query = VehicleMerk::withPerformer();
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

    public function findVehicleMerkById($id)
    {
        try {
            $data = VehicleMerk::active()->where('id', $id)->first();

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createVehicleMerk(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleMerk = VehicleMerk::create([
                'vehicle_merk' => $request->vehicle_merk,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateVehicleMerk(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleMerk = VehicleMerk::find($request->id);

            if (!$VehicleMerk) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $VehicleMerk->update([
                'vehicle_merk' => $request->vehicle_merk,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteVehicleMerk(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            VehicleMerk::whereIn('id', $id)->get()->map(fn ($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

}
