<?php

namespace App\Http\Controllers\Web\Master;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Repositories\Permission\PermissionRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    protected $permissionRepository;

    public function __construct(PermissionRepositoryInterface $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    public function index()
    {
        return view('cms.master.permission');
    }

    public function fetch(Request $request)
    {
        return $this->permissionRepository->getData($request);
    }

    public function find($id)
    {
        if (!$id) {
            ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }
        return $this->permissionRepository->findData($id);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'group' => 'required|string',
            'name' => [
                    'required',
                    Rule::unique('permissions', 'name')->ignore($request->id, 'id'),
                ],
        ]);
        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }
        return $this->permissionRepository->createData($request);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'group' => 'required|string',
            'name' => [
                'required',
                Rule::unique('permissions', 'name')->ignore($request->id, 'id'),
            ],
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }
        return $this->permissionRepository->updateData($request);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }
        return $this->permissionRepository->deleteData($request);
    }
}