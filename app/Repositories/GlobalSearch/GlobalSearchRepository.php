<?php

namespace App\Repositories\GlobalSearch;

use App\Repositories\GlobalSearch\GlobalSearchRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

use App\Models\Master\FuelType;
use App\Models\View\VW_Vehicle;
use App\Models\View\VW_VehicleRent;
use App\Models\User;

use Exception;

use DB;
use Genie;

class GlobalSearchRepository implements GlobalSearchRepositoryInterface
{

    public function search($keyword)
    {
        try {

            $result = [
                'fuel_type' => [
                    'name' => 'Fuel type',
                    'link' => route('app.fuel-type.index'),
                    'data' => FuelType::search($keyword)->get(5)->map(fn($item) => [
                        'id' => $item->id,
                        'field1' => $item->fuel_type,
                    ])
                ],
                'vehicle' => [
                    'name' => 'Vehicle',
                    'link' => route('app.vehicle.index'),
                    'data' => VW_Vehicle::search($keyword)->get(5)->map(fn($item) => [
                        'id' => $item->id,
                        'field1' => $item->license_plate,
                        'field2' => $item->vehicle_company_number,
                    ])
                ],
                'vehicle_rent' => [
                    'name' => 'Vehicle Rent',
                    'link' => route('app.vehicle-rent.index'),
                    'data' => VW_VehicleRent::search($keyword)->get(5)->map(fn($item) => [
                        'id' => $item->id,
                        'field1' => $item->license_plate,
                        'field2' => $item->vehicle_company_number,
                        'field3' => $item->spk_number,
                    ])
                ],
                'user' => [
                    'name' => 'User',
                    'link' => route('app.fuel-type.index'),
                    'data' => User::search($keyword)->get(5)->map(fn($item) => [
                        'id' => $item->id,
                        'field1' => $item->name,
                    ])
                ],
            ];

            return ApiResponse::sendResponse($result, "Success fetch data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}
