<?php

namespace App\Helpers;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApiResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function rollback($e, $message = 'Something went wrong! Process not completed, please contact Administrator.', $status = 500)
    {
        DB::rollBack();
        self::throw($e, $message, $status);
    }

    public static function throw($e, $message = 'Something went wrong! Process not completed', $status = 500)
    {
        Log::channel('app_log')->info($e);
        throw new HttpResponseException(response()->json(['status' => false, 'data' => null, 'message' => $e ? $e->getMessage() : $message], $status));
    }

    public static function sendResponse($result, $message = null, $code = 200)
    {
        $response = [
            'success' => true,
            'data' => $result,
        ];

        if (!empty($message)) {
            $response['message'] = $message;
        }

        return response()->json($response, $code);
    }
}
