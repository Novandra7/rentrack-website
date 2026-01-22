<?php

namespace App\Repositories\Vehicle;

use Illuminate\Http\Request;

interface VehicleRepositoryInterface
{
    public function createVehicle(Request $request);
    public function getVehicle(Request $request);
    public function findVehicleById($id, $isDetail);
    public function updateVehicle(Request $request);
    public function deleteVehicle(Request $request);
}
