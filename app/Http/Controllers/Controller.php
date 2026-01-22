<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

abstract class Controller
{
    protected function successResponse($message = null, $data = null)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], 200);
    }

    protected function errorResponse($e, $message = 'Internal server error', $code = 500)
    {
        DB::rollBack();
        Log::error($e);
        return response()->json(['success' => false, 'message' => $e ? $e->getMessage() ? $e->getMessage() : $message : $message, 'data' => null], $code);
    }
}