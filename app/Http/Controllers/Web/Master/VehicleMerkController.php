<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\VehicleMerk\VehicleMerkRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VehicleMerkController extends Controller
{
    protected $vehicleMerkRepository;

    public function __construct(VehicleMerkRepositoryInterface $vehicleMerkRepository)
    {
        $this->vehicleMerkRepository = $vehicleMerkRepository;
    }

    public function index() {
        return view('cms.master.vehicle_merk');
    }

    public function fetch(Request $request){
        return $this->vehicleMerkRepository->getVehicleMerk($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->vehicleMerkRepository->findVehicleMerkById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'vehicle_merk' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleMerkRepository->createVehicleMerk($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'vehicle_merk' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleMerkRepository->updateVehicleMerk($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleMerkRepository->deleteVehicleMerk($request);
    }
}
