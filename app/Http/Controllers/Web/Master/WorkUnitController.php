<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\WorkUnit\WorkUnitRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class WorkUnitController extends Controller
{
    protected $workUnitRepository;

    public function __construct(WorkUnitRepositoryInterface $workUnitRepository)
    {
        $this->workUnitRepository = $workUnitRepository;
    }

    public function index() {
        return view('cms.master.work_unit');
    }

    public function fetch(Request $request){
        return $this->workUnitRepository->getWorkUnit($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->workUnitRepository->findWorkUnitById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'work_unit_name' => 'required',
            'work_unit_code' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->workUnitRepository->createWorkUnit($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'work_unit_name' => 'required',
            'work_unit_code' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->workUnitRepository->updateWorkUnit($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->workUnitRepository->deleteWorkUnit($request);
    }
}
