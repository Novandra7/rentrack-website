<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Models\VehicleMerk;
use App\Repositories\VehicleMerk\VehicleMerkRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class VehicleMerkController extends Controller
{
    protected $vehicleMerkRepository;

    public function __construct(VehicleMerkRepositoryInterface $vehicleMerkRepository)
    {
        $this->vehicleMerkRepository = $vehicleMerkRepository;
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
