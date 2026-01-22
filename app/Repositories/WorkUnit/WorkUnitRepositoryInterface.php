<?php

namespace App\Repositories\WorkUnit;
use Illuminate\Http\Request;

interface WorkUnitRepositoryInterface
{
    public function createWorkUnit(Request $request);
    public function getWorkUnit(Request $request);
    public function findWorkUnitById($id);
    public function updateWorkUnit(Request $request);
    public function deleteWorkUnit(Request $request);
}
