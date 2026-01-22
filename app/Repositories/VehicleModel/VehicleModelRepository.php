<?php

namespace App\Repositories\VehicleModel;

use App\Repositories\VehicleModel\VehicleModelRepositoryInterface;
use App\Models\Master\VehicleModel;
use App\Models\View\VW_VehicleModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use Exception;

use DB;
use Genie;

class VehicleModelRepository implements VehicleModelRepositoryInterface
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

    public function getVehicleModel(Request $request)
    {
        try {
            $query = VW_VehicleModel::withPerformer();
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

    public function findVehicleModelById($id)
    {
        try {
            $data = VehicleModel::active()->where('id', $id)->first();

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createVehicleModel(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleModel = VehicleModel::create([
                'vehicle_merk_id' => $request->vehicle_merk_id,
                'vehicle_model' => $request->vehicle_model,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateVehicleModel(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleModel = VehicleModel::find($request->id);

            if (!$VehicleModel) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $VehicleModel->update([
                'vehicle_merk_id' => $request->vehicle_merk_id,
                'vehicle_model' => $request->vehicle_model,
            ]);

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteVehicleModel(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            VehicleModel::whereIn('id', $id)->get()->map(fn ($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

}
