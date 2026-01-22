<?php

namespace App\Http\Controllers\Web\Master;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Repositories\Role\RoleRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    protected $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function index()
    {
        return view('cms.master.role.index');
    }

    public function fetch(Request $request)
    {
        return $this->roleRepository->getData($request);
    }

    public function fetchRoleAndPermissionList(Request $request)
    {
        return $this->roleRepository->fetchRoleAndPermissionList($request);
    }

    public function find($id)
    {
        if (!$id) {
            ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }
        return $this->roleRepository->findData($id);
    }

    public function findRolePermission($id)
    {
        if (!$id) {
            ApiResponse::rollback(null, ['Parameter is not valid'], 422);
        }
        return $this->roleRepository->findRolePermission($id);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                    'required',
                    Rule::unique('roles', 'name')->ignore($request->id, 'id'),
                ],
        ]);
        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }
        return $this->roleRepository->createData($request);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'name' => [
                'required',
                Rule::unique('roles', 'name')->ignore($request->id, 'id'),
            ],
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }
        return $this->roleRepository->updateData($request);
    }

    public function assignPermission(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'permission' => 'required|array',
        ]);

        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }
        return $this->roleRepository->assignPermission($request);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse(null, $validator->errors()->all(), 422);
        }
        return $this->roleRepository->deleteData($request);
    }
}