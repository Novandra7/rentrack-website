<?php

namespace App\Repositories\FuelType;
use Illuminate\Http\Request;

interface FuelTypeRepositoryInterface
{
    public function createFuelType(Request $request);
    public function getFuelType(Request $request);
    public function findFuelTypeById($id);
    public function updateFuelType(Request $request);
    public function deleteFuelType(Request $request);
}
