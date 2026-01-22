<?php

use App\Events\NewNotificationEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\ApiAuthController;
use App\Http\Controllers\Api\V1\ApiController;

Route::prefix('V1')->group(function () {
    Route::post('/verify', [ApiAuthController::class, 'verify'])->name('api.verify');
    Route::get('/testing', function () {
        return response()->json(['message' => 'API is working']);
    });
    Route::get('/notification', function () {
        try {
            $notificationEvent = event(new NewNotificationEvent('testing', 'gabolehe kasar', 'COCD_YKQYM5nTy3U'));
            return $notificationEvent;
        } catch (Exception $e) {
            return response()->json(['message' => "error :$e"]);
        }
    });
    Route::get('/filehub/attachment/{filename}', [ApiController::class, 'fetchFile']);
    Route::post('/delete-notification', [ApiController::class, 'deleteNotification']);

    Route::middleware(['auth:sanctum', 'throttle:100,1'])->group(function () {
        Route::get('/vehicle-active', [ApiController::class, 'fetchVehicleActive']);
        Route::get('/active-rental', [ApiController::class, 'fetchActiveRentalValue']);
        Route::get('/end-contract', [ApiController::class, 'fetchEndContractThisYear']);
        Route::get('/average-duration', [ApiController::class, 'fetchAverageDuration']);
        Route::get('/rental-detail', [ApiController::class, 'fetchVehicleRent']);
        Route::get('/fetch-notifications', [ApiController::class, 'fetchNotifications']);
        Route::put('/set-token/{id}', [ApiController::class, 'setFcmToken']);
        Route::post('/update-profile/{id}', [ApiController::class, 'updateProfile']);

        // ROUTE SIGN OUT
        Route::get('/signout', [ApiAuthController::class, 'signOut']);

        // ROUTE USER
        Route::get('/user', [ApiAuthController::class, 'signOut']);
    });
});
