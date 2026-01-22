<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\NewNotificationEvent;
use App\Http\Controllers\Controller;
use App\Helpers\Helpers;
use App\Models\Master\Vehicle;
use App\Models\NotificationLogs;
use App\Models\Transaction\VehicleRent;
use App\Models\User;
use App\Models\View\VW_VehicleRent;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Throwable;

class APiController extends Controller
{
    public function fetchVehicleActive()
    {
        try {
            $data = Vehicle::whereHas('contractActive')->count();
            return $this->successResponse('Success Fetch Data', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function fetchActiveRentalValue()
    {
        try {
            $data = VehicleRent::where('start_rent', '<=', Carbon::today())
                ->where('end_rent', '>=', Carbon::today())
                ->sum('rent_price');
            $data = Helpers::truncateTerbilang($data);
            return $this->successResponse('Success Fetch Data', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function fetchEndContractThisYear()
    {
        try {
            $data = VW_VehicleRent::query()->endingThisYear()->get();
            return $this->successResponse('Success Fetch Data', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function fetchAverageDuration()
    {
        try {
            $data = VehicleRent::averageContractDuration();
            return $this->successResponse('Success Fetch Data', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }
    public function fetchVehicleRent()
    {
        try {
            $data = VW_VehicleRent::with(['attachment' => function ($q) {
                $q->where('deleted_at', null);
            }, 'vehicle.attachment' => function ($q) {
                $q->where('deleted_at', null);
            }])->active()->get();
            return $this->successResponse('Success Fetch Data', $data);
        } catch (Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function fetchFile(Request $request)
    {
        $path = storage_path('app/public/attachment/' . $request->filename);

        if (!file_exists($path)) {
            return response()->json(['message' => 'File not found'], 404)
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type');
        }

        return response()->file($path, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type',
        ]);
    }

    public function fetchNotifications()
    {
        try {
            $data = NotificationLogs::all();
            return $this->successResponse('Success Fetch Data', $data);
        } catch (\Throwable $e) {
            return $this->errorResponse($e, 'User Unauthenticated', 401);
        }
    }

    public function deleteNotification(Request $request)
    {
        try {
            $notification = NotificationLogs::find($request->id);
            $notification->delete();
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function setFcmToken(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->fcm_token = $request->fcm_token;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Token berhasil diperbarui',
                'data' => $user
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateProfile(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'username' => 'required|string|max:100|unique:users,username,' . $id,
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
            ]);

            $user = User::findOrFail($id);

            $user->update($validatedData);

            return $this->successResponse('Profile updated successfully', $user);
        } catch (\Throwable $e) {
            return $this->errorResponse($e, 'Failed to update profile', 400);
        }
    }
}
