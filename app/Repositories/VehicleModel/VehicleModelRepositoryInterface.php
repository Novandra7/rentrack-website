<?php

namespace App\Repositories\VehicleModel;
use Illuminate\Http\Request;

interface VehicleModelRepositoryInterface
{
    public function createVehicleModel(Request $request);
    public function getVehicleModel(Request $request);
    public function findVehicleModelById($id);
    public function updateVehicleModel(Request $request);
    public function deleteVehicleModel(Request $request);
}
