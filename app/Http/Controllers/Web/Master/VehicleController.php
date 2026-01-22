<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VehicleController extends Controller
{
    protected $vehicleRepository;

    public function __construct(VehicleRepositoryInterface $vehicleRepository)
    {
        $this->vehicleRepository = $vehicleRepository;
    }

    public function index()
    {
        return view('cms.master.vehicle');
    }

    public function fetch(Request $request)
    {
        return $this->vehicleRepository->getVehicle($request);
    }

    public function find(Request $request, $id)
    {
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }
        $isDetail = false;
        if ($request->query('q')) {
            $isDetail = true;
        }

        return $this->vehicleRepository->findVehicleById($id, $isDetail);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fuel_type_id' => 'required',
            'vehicle_type_id' => 'required',
            'vehicle_model_id' => 'required',
            'vendor_id' => 'required',
            'manufacture_year' => 'required',
            'license_plate' => 'required',
            'vehicle_company_number' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->createVehicle($request);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'fuel_type_id' => 'required',
            'vehicle_type_id' => 'required',
            'vehicle_model_id' => 'required',
            'vendor_id' => 'required',
            'manufacture_year' => 'required',
            'license_plate' => 'required',
            'vehicle_company_number' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->updateVehicle($request);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->deleteVehicle($request);
    }
}
