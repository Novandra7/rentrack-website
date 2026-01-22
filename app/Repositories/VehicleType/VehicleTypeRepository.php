<?php

namespace App\Repositories\VehicleType;

use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Models\Master\VehicleType;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use Exception;

use DB;
use Genie;

class VehicleTypeRepository implements VehicleTypeRepositoryInterface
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

    public function getVehicleType(Request $request)
    {
        try {
            $query = VehicleType::withPerformer();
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

    public function findVehicleTypeById($id)
    {
        try {
            $data = VehicleType::active()->where('id', $id)->first();

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createVehicleType(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleType = VehicleType::create([
                'vehicle_type' => $request->vehicle_type,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateVehicleType(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleType = VehicleType::find($request->id);

            if (!$VehicleType) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $VehicleType->update([
                'vehicle_type' => $request->vehicle_type,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteVehicleType(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            VehicleType::whereIn('id', $id)->get()->map(fn ($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

}
