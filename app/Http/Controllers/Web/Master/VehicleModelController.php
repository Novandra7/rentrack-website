<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\VehicleModel\VehicleModelRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VehicleModelController extends Controller
{
    protected $vehicleModelRepository;

    public function __construct(VehicleModelRepositoryInterface $vehicleModelRepository)
    {
        $this->vehicleModelRepository = $vehicleModelRepository;
    }

    public function index() {
        return view('cms.master.vehicle_model');
    }

    public function fetch(Request $request){
        return $this->vehicleModelRepository->getVehicleModel($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->vehicleModelRepository->findVehicleModelById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'vehicle_model' => 'required',
            'vehicle_merk_id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleModelRepository->createVehicleModel($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'vehicle_model' => 'required',
            'vehicle_merk_id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleModelRepository->updateVehicleModel($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleModelRepository->deleteVehicleModel($request);
    }
}
