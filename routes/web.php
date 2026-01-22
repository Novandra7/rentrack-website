<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DummyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Controllers\Web\UserNotificationController;
use App\Http\Controllers\Web\Master\FuelTypeController;
use App\Http\Controllers\Web\Master\LocationController;
use App\Http\Controllers\Web\Master\VehicleMerkController;
use App\Http\Controllers\Web\Master\VehicleTypeController;
use App\Http\Controllers\Web\Master\VehicleModelController;
use App\Http\Controllers\Web\Master\VehicleController;
use App\Http\Controllers\Web\Master\VendorController;
use App\Http\Controllers\Web\Master\WorkUnitController;
use App\Http\Controllers\Web\Master\PermissionController;
use App\Http\Controllers\Web\Master\RoleController;
use App\Http\Controllers\Web\Master\UserController;
use App\Http\Controllers\Web\Transaction\VehicleRentController;

Route::get('/', [HomeController::class, 'index'])->name('app.auth');
Route::post('/verify', [AuthController::class, 'verify'])->name('app.verify');
Route::get('/dummy', [DummyController::class, 'index'])->name('dummy');

Route::middleware(['auth:web', 'throttle:100,1'])->group(function () {

    Route::prefix('app')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('app.home');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('app.dashboard');
        Route::get('/dashboard/weather', [DashboardController::class, 'fetchWeather'])->name('app.dashboard.weather');
        Route::get('/search/{keyword}', [SearchController::class, 'index'])->name('app.search');
        Route::get('/user-notification/{userId}/{page}/{lastDate?}', [UserNotificationController::class, 'index'])->name('app.user-notification');

        // FUEL TYPE
        Route::get('/fuel-type', [FuelTypeController::class, 'index'])->name('app.fuel-type.index');
        Route::post('/fuel-type/fetch', [FuelTypeController::class, 'fetch'])->name('app.fuel-type.fetch');
        Route::get('/fuel-type/find/{id}', [FuelTypeController::class, 'find'])->name('app.fuel-type.find');
        Route::post('/fuel-type/store', [FuelTypeController::class, 'store'])->name('app.fuel-type.store');
        Route::post('/fuel-type/update', [FuelTypeController::class, 'update'])->name('app.fuel-type.update');
        Route::post('/fuel-type/delete', [FuelTypeController::class, 'delete'])->name('app.fuel-type.delete');

        // LOCATION
        Route::get('/location', [LocationController::class, 'index'])->name('app.location.index');
        Route::post('/location/fetch', [LocationController::class, 'fetch'])->name('app.location.fetch');
        Route::get('/location/find/{id}', [LocationController::class, 'find'])->name('app.location.find');
        Route::post('/location/store', [LocationController::class, 'store'])->name('app.location.store');
        Route::post('/location/update', [LocationController::class, 'update'])->name('app.location.update');
        Route::post('/location/delete', [LocationController::class, 'delete'])->name('app.location.delete');

        // VEHICLE MERK
        Route::get('/vehicle-merk', [VehicleMerkController::class, 'index'])->name('app.vehicle-merk.index');
        Route::post('/vehicle-merk/fetch', [VehicleMerkController::class, 'fetch'])->name('app.vehicle-merk.fetch');
        Route::get('/vehicle-merk/find/{id}', [VehicleMerkController::class, 'find'])->name('app.vehicle-merk.find');
        Route::post('/vehicle-merk/store', [VehicleMerkController::class, 'store'])->name('app.vehicle-merk.store');
        Route::post('/vehicle-merk/update', [VehicleMerkController::class, 'update'])->name('app.vehicle-merk.update');
        Route::post('/vehicle-merk/delete', [VehicleMerkController::class, 'delete'])->name('app.vehicle-merk.delete');

        // VEHICLE TYPE
        Route::get('/vehicle-type', [VehicleTypeController::class, 'index'])->name('app.vehicle-type.index');
        Route::post('/vehicle-type/fetch', [VehicleTypeController::class, 'fetch'])->name('app.vehicle-type.fetch');
        Route::get('/vehicle-type/find/{id}', [VehicleTypeController::class, 'find'])->name('app.vehicle-type.find');
        Route::post('/vehicle-type/store', [VehicleTypeController::class, 'store'])->name('app.vehicle-type.store');
        Route::post('/vehicle-type/update', [VehicleTypeController::class, 'update'])->name('app.vehicle-type.update');
        Route::post('/vehicle-type/delete', [VehicleTypeController::class, 'delete'])->name('app.vehicle-type.delete');

        // VEHICLE MODEL
        Route::get('/vehicle-model', [VehicleModelController::class, 'index'])->name('app.vehicle-model.index');
        Route::post('/vehicle-model/fetch', [VehicleModelController::class, 'fetch'])->name('app.vehicle-model.fetch');
        Route::get('/vehicle-model/find/{id}', [VehicleModelController::class, 'find'])->name('app.vehicle-model.find');
        Route::post('/vehicle-model/store', [VehicleModelController::class, 'store'])->name('app.vehicle-model.store');
        Route::post('/vehicle-model/update', [VehicleModelController::class, 'update'])->name('app.vehicle-model.update');
        Route::post('/vehicle-model/delete', [VehicleModelController::class, 'delete'])->name('app.vehicle-model.delete');

        // VEHICLE
        Route::get('/vehicle', [VehicleController::class, 'index'])->name('app.vehicle.index');
        Route::post('/vehicle/fetch', [VehicleController::class, 'fetch'])->name('app.vehicle.fetch');
        Route::get('/vehicle/find/{id}', [VehicleController::class, 'find'])->name('app.vehicle.find');
        Route::post('/vehicle/store', [VehicleController::class, 'store'])->name('app.vehicle.store');
        Route::post('/vehicle/update', [VehicleController::class, 'update'])->name('app.vehicle.update');
        Route::post('/vehicle/delete', [VehicleController::class, 'delete'])->name('app.vehicle.delete');

        // VENDOR
        Route::get('/vendor', [VendorController::class, 'index'])->name('app.vendor.index');
        Route::post('/vendor/fetch', [VendorController::class, 'fetch'])->name('app.vendor.fetch');
        Route::get('/vendor/find/{id}', [VendorController::class, 'find'])->name('app.vendor.find');
        Route::post('/vendor/store', [VendorController::class, 'store'])->name('app.vendor.store');
        Route::post('/vendor/update', [VendorController::class, 'update'])->name('app.vendor.update');
        Route::post('/vendor/delete', [VendorController::class, 'delete'])->name('app.vendor.delete');

        // WORK UNIT
        Route::get('/work-unit', [WorkUnitController::class, 'index'])->name('app.work-unit.index');
        Route::post('/work-unit/fetch', [WorkUnitController::class, 'fetch'])->name('app.work-unit.fetch');
        Route::get('/work-unit/find/{id}', [WorkUnitController::class, 'find'])->name('app.work-unit.find');
        Route::post('/work-unit/store', [WorkUnitController::class, 'store'])->name('app.work-unit.store');
        Route::post('/work-unit/update', [WorkUnitController::class, 'update'])->name('app.work-unit.update');
        Route::post('/work-unit/delete', [WorkUnitController::class, 'delete'])->name('app.work-unit.delete');


        // VEHICLE RENT
        Route::get('/vehicle-rent', [VehicleRentController::class, 'index'])->name('app.vehicle-rent.index');
        Route::post('/vehicle-rent/fetch', [VehicleRentController::class, 'fetch'])->name('app.vehicle-rent.fetch');
        Route::get('/vehicle-rent/find/{id}', [VehicleRentController::class, 'find'])->name('app.vehicle-rent.find');
        Route::post('/vehicle-rent/store', [VehicleRentController::class, 'store'])->name('app.vehicle-rent.store');
        Route::post('/vehicle-rent/update', [VehicleRentController::class, 'update'])->name('app.vehicle-rent.update');
        Route::post('/vehicle-rent/delete', [VehicleRentController::class, 'delete'])->name('app.vehicle-rent.delete');

        // USER
        Route::get('/user', [UserController::class, 'index'])->name('app.user.index');
        Route::post('/user/fetch', [UserController::class, 'fetch'])->name('app.user.fetch');
        Route::get('/user/find/{id}', [UserController::class, 'find'])->name('app.user.find');
        Route::post('/user/store', [UserController::class, 'store'])->name('app.user.store');
        Route::post('/user/update', [UserController::class, 'update'])->name('app.user.update');
        Route::post('/user/delete', [UserController::class, 'delete'])->name('app.user.delete');


        // Data Permission - Role & Permission
        Route::get('/permission', [PermissionController::class, 'index'])->name('app.permission.index');
        Route::post('/permission/fetch', [PermissionController::class, 'fetch'])->name('app.permission.fetch');
        Route::get('/permission/find/{id}', [PermissionController::class, 'find'])->name('app.permission.find');
        Route::post('/permission/store', [PermissionController::class, 'store'])->name('app.permission.store');
        Route::post('/permission/update', [PermissionController::class, 'update'])->name('app.permission.update');
        Route::post('/permission/delete', [PermissionController::class, 'delete'])->name('app.permission.delete');

        // Data Role - Role & Permission
        Route::get('/role', [RoleController::class, 'index'])->name('app.role.index');
        Route::post('/role/fetch', [RoleController::class, 'fetch'])->name('app.role.fetch');
        Route::post('/role/permission/fetch', [RoleController::class, 'fetchRoleAndPermissionList'])->name('app.role.permission.fetch');
        Route::get('/role/find/{id}', [RoleController::class, 'find'])->name('app.role.find');
        Route::get('/role/permission/find/{id}', [RoleController::class, 'findRolePermission'])->name('app.role.permission.find');
        Route::post('/role/store', [RoleController::class, 'store'])->name('app.role.store');
        Route::post('/role/update', [RoleController::class, 'update'])->name('app.role.update');
        Route::post('/role/assign-permission', [RoleController::class, 'assignPermission'])->name('app.role.assign-permission');
        Route::post('/role/delete', [RoleController::class, 'delete'])->name('app.role.delete');
    });

    // ROUTE SIGN OUT
    Route::get('/signout', [AuthController::class, 'signOut'])->name('app.signOut');
});
