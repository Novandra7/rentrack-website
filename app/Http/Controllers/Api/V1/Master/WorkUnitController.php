<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Models\Vendor;
use App\Repositories\Vendor\VendorRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class VendorController extends Controller
{
    protected $workUnitRepository;

    public function __construct(VendorRepositoryInterface $workUnitRepository)
    {
        $this->workUnitRepository = $workUnitRepository;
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
