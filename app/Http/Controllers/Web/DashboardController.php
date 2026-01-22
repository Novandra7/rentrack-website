<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Http;
use App\Models\Role;
use App\Models\Master\Vehicle;
use App\Models\Transaction\VehicleRent;
use App\Models\View\VW_VehicleRent;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {

        // dd(auth()->user()->roles, auth()->user()->getAllPermissions(), auth()->user()->can('add articles'));
        $vehicleActive = Vehicle::whereHas('contractActive')->count();
        $activeRentalValue = VehicleRent::where('start_rent', '<=', Carbon::today())
            ->where('end_rent', '>=', Carbon::today())
            ->sum('rent_price');
        $endContractThisYear = VW_VehicleRent::query()->endingThisYear()->get();
        $averageDuration = VehicleRent::averageContractDuration();
        // dd($endContractThisYear);

        return view('cms.index', compact('vehicleActive', 'activeRentalValue', 'endContractThisYear', 'averageDuration'));
    }
    public function signOut()
    {
        try {
            Auth::logout();
            return redirect()->route('app.auth');
        } catch (Exception $e) {
            throw new Exception("An error occurred during sign out.");
        }
    }

    public function fetchWeather()
    {
        $url = config('constants.API_WEATHER_BMKG');

        try {
            // $response = Http::get($url); menggunakan sertivikasi SSL
            $response = Http::withoutVerifying()->get($url);
            $data = $response->json();

            // Pastikan data memiliki struktur yang benar
            if (!isset($data['data'])) {
                return response()->json(['error' => 'Invalid API response'], 500);
            }

            $weather = [];
            foreach ($data['data'][0]['cuaca'] as $day) {
                if (is_array($day)) {
                    foreach ($day as $item) {
                        $item = (object) $item;
                        $tanggal = Carbon::parse($item->datetime);

                        if (($tanggal->isToday() && $tanggal->greaterThan(Carbon::now())) ||
                            $tanggal->equalTo(Carbon::tomorrow()->startOfDay())
                        ) {

                            if (empty($weather)) {
                                $weather = [
                                    'date' => Carbon::now()->format('Y-m-d'),
                                    'temperature' => $item->t ?? '--',
                                    'description' => $item->weather_desc ?? '--',
                                    'image' => $item->image ?? null,
                                ];
                            }
                        }
                    }
                }
            }

            return response()->json($weather);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

// CHART
// 1. jumlah kendaraan aktif
// 2. list rental habis tahun ini , bulan ini, minggu ini
// 3. total nilai kendaraan aktif sewa pertahun
// 4. jumlah sewa aktif