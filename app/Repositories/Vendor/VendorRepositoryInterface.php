<?php

namespace App\Repositories\Vendor;
use Illuminate\Http\Request;

interface VendorRepositoryInterface
{
    public function createVendor(Request $request);
    public function getVendor(Request $request);
    public function findVendorById($id);
    public function updateVendor(Request $request);
    public function deleteVendor(Request $request);
}
