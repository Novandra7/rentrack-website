<?php

namespace App\Repositories\VehicleRent;
use Illuminate\Http\Request;

interface VehicleRentRepositoryInterface
{
    public function createVehicleRent(Request $request);
    public function getVehicleRent(Request $request);
    public function findVehicleRentById($id, $isDetail);
    public function updateVehicleRent(Request $request);
    public function deleteVehicleRent(Request $request);
}
