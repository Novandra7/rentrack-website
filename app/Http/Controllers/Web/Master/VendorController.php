<?php

namespace App\Http\Controllers\Web\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Vendor\VendorRepositoryInterface;
use App\Helpers\ApiResponse;
use Genie;
use Throwable;

class VendorController extends Controller
{
    protected $vendorRepository;

    public function __construct(VendorRepositoryInterface $vendorRepository)
    {
        $this->vendorRepository = $vendorRepository;
    }

    public function index() {
        return view('cms.master.vendor');
    }

    public function fetch(Request $request){
        return $this->vendorRepository->getVendor($request);
    }

    public function find($id){
        if (!$id) {
            return ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }

        return $this->vendorRepository->findVendorById($id);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'vendor_name' => 'required',
            'vendor_phone' => 'required',
            'vendor_email' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        return $this->vendorRepository->createVendor($request);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'vendor_name' => 'required',
            'vendor_phone' => 'required',
            'vendor_email' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vendorRepository->updateVendor($request);
    }

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }

        return $this->vendorRepository->deleteVendor($request);
    }
}
