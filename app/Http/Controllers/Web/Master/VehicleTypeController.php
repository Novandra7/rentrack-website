<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VehicleTypeController extends Controller
{
    protected $vehicleTypeRepository;

    public function __construct(VehicleTypeRepositoryInterface $vehicleTypeRepository)
    {
        $this->vehicleTypeRepository = $vehicleTypeRepository;
    }

    public function index() {
        return view('cms.master.vehicle_type');
    }

    public function fetch(Request $request){
        return $this->vehicleTypeRepository->getVehicleType($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->vehicleTypeRepository->findVehicleTypeById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'vehicle_type' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleTypeRepository->createVehicleType($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'vehicle_type' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleTypeRepository->updateVehicleType($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleTypeRepository->deleteVehicleType($request);
    }
}
