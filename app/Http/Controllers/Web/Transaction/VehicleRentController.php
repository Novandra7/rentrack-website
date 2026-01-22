<?php

namespace App\Http\Controllers\Web\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\VehicleRent\VehicleRentRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VehicleRentController extends Controller
{
    protected $vehicleRepository;

    public function __construct(VehicleRentRepositoryInterface $vehicleRepository)
    {
        $this->vehicleRepository = $vehicleRepository;
    }

    public function index()
    {
        return view('cms.transaction.vehicle_rent.vehicle_rent');
    }

    public function fetch(Request $request)
    {
        return $this->vehicleRepository->getVehicleRent($request);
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
        return $this->vehicleRepository->findVehicleRentById($id, $isDetail);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'spk_number' => 'required',
            'vehicle_id' => 'required',
            'location_id' => 'required',
            'user_work_unit_id' => 'required',
            'start_rent' => 'required',
            'end_rent' => 'required',
            'rent_status' => 'required',
            'rent_price' => 'required',
            'previous_contract_id' => 'required_if:rent_status,Active'
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->createVehicleRent($request);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'spk_number' => 'required',
            'vehicle_id' => 'required',
            'location_id' => 'required',
            'user_work_unit_id' => 'required',
            'start_rent' => 'required',
            'end_rent' => 'required',
            'rent_price' => 'required',
            'previous_contract_id' => 'required_if:rent_status,Active'

        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->updateVehicleRent($request);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vehicleRepository->deleteVehicleRent($request);
    }
}
