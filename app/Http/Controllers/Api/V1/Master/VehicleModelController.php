<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Models\VehicleModel;
use App\Repositories\VehicleModel\VehicleModelRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class VehicleModelController extends Controller
{
    protected $vehicleModelRepository;

    public function __construct(VehicleModelRepositoryInterface $vehicleModelRepository)
    {
        $this->vehicleModelRepository = $vehicleModelRepository;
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
