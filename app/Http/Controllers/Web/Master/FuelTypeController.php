<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\FuelType\FuelTypeRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;
use Illuminate\Support\Facades\Auth;

class FuelTypeController extends Controller
{
    protected $fuelTypeRepository;

    public function __construct(FuelTypeRepositoryInterface $fuelTypeRepository)
    {
        $this->fuelTypeRepository = $fuelTypeRepository;
    }

    public function index() {
        return view('cms.master.fuel_type');
    }

    public function fetch(Request $request){
        return $this->fuelTypeRepository->getFuelType($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->fuelTypeRepository->findFuelTypeById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'fuel_type' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->fuelTypeRepository->createFuelType($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'fuel_type' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->fuelTypeRepository->updateFuelType($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->fuelTypeRepository->deleteFuelType($request);
    }
}
