<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
use App\Traits\NotifyWhenStatusChanged;
use App\Models\Mid\Attachment;
use App\Models\Transaction\VehicleRent;
use Carbon\Carbon;

class Vehicle extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    use Searchable;

    protected $table = 'ms_vehicle';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'license_plat' => $this->license_plat,
            'vehicle_company_number' => $this->vehicle_company_number,
        ];
    }

    public function attachment()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function contractActive()
    {
        return $this->hasMany(VehicleRent::class, 'vehicle_id', 'id')->where('start_rent', '<=', Carbon::today())->where('end_rent', '>=', Carbon::today());
    }

}
