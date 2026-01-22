<?php

namespace App\Repositories\VehicleType;
use Illuminate\Http\Request;

interface VehicleTypeRepositoryInterface
{
    public function createVehicleType(Request $request);
    public function getVehicleType(Request $request);
    public function findVehicleTypeById($id);
    public function updateVehicleType(Request $request);
    public function deleteVehicleType(Request $request);
}
