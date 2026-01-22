<?php

namespace App\Repositories\Location;
use Illuminate\Http\Request;

interface LocationRepositoryInterface
{
    public function createLocation(Request $request);
    public function getLocation(Request $request);
    public function findLocationById($id);
    public function updateLocation(Request $request);
    public function deleteLocation(Request $request);
}
