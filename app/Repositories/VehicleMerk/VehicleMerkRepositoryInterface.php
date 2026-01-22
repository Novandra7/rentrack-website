<?php

namespace App\Repositories\VehicleMerk;
use Illuminate\Http\Request;

interface VehicleMerkRepositoryInterface
{
    public function createVehicleMerk(Request $request);
    public function getVehicleMerk(Request $request);
    public function findVehicleMerkById($id);
    public function updateVehicleMerk(Request $request);
    public function deleteVehicleMerk(Request $request);
}
