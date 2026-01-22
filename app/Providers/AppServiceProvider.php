<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonalAccessToken;
use App\Models\User;
use App\Models\BaseModel;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Http\Request;
use Laravel\Sanctum\Sanctum;
use App\Helpers\Helpers;
use App\Repositories\Api\ApiRepository;
use App\Repositories\Api\ApiRepositoryInterface;
use App\Repositories\Auth\AuthRepositoryInterface;
use App\Repositories\Auth\AuthRepository;
use App\Repositories\FuelType\FuelTypeRepositoryInterface;
use App\Repositories\FuelType\FuelTypeRepository;
use App\Repositories\Location\LocationRepositoryInterface;
use App\Repositories\Location\LocationRepository;
use App\Repositories\VehicleMerk\VehicleMerkRepositoryInterface;
use App\Repositories\VehicleMerk\VehicleMerkRepository;
use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Repositories\VehicleType\VehicleTypeRepository;
use App\Repositories\VehicleModel\VehicleModelRepositoryInterface;
use App\Repositories\VehicleModel\VehicleModelRepository;
use App\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Repositories\Vehicle\VehicleRepository;
use App\Repositories\VehicleRent\VehicleRentRepositoryInterface;
use App\Repositories\VehicleRent\VehicleRentRepository;
use App\Repositories\Vendor\VendorRepositoryInterface;
use App\Repositories\Vendor\VendorRepository;
use App\Repositories\WorkUnit\WorkUnitRepositoryInterface;
use App\Repositories\WorkUnit\WorkUnitRepository;
use App\Repositories\GlobalSearch\GlobalSearchRepositoryInterface;
use App\Repositories\GlobalSearch\GlobalSearchRepository;
use App\Repositories\UserNotification\UserNotificationRepositoryInterface;
use App\Repositories\UserNotification\UserNotificationRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\Permission\PermissionRepositoryInterface;
use App\Repositories\Permission\PermissionRepository;
use App\Repositories\Role\RoleRepositoryInterface;
use App\Repositories\Role\RoleRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserNotificationRepositoryInterface::class, UserNotificationRepository::class);
        $this->app->bind(GlobalSearchRepositoryInterface::class, GlobalSearchRepository::class);
        $this->app->bind(WorkUnitRepositoryInterface::class, WorkUnitRepository::class);
        $this->app->bind(VendorRepositoryInterface::class, VendorRepository::class);
        $this->app->bind(VehicleRentRepositoryInterface::class, VehicleRentRepository::class);
        $this->app->bind(VehicleRepositoryInterface::class, VehicleRepository::class);
        $this->app->bind(VehicleModelRepositoryInterface::class, VehicleModelRepository::class);
        $this->app->bind(VehicleTypeRepositoryInterface::class, VehicleTypeRepository::class);
        $this->app->bind(VehicleMerkRepositoryInterface::class, VehicleMerkRepository::class);
        $this->app->bind(LocationRepositoryInterface::class, LocationRepository::class);
        $this->app->bind(FuelTypeRepositoryInterface::class, FuelTypeRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(ApiRepositoryInterface::class, ApiRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        AliasLoader::getInstance([
            'Genie' => Helpers::class,
            'BaseModel' => BaseModel::class,
        ]);
    }
}
