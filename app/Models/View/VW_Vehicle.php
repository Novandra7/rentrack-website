<?php

namespace App\Models\View;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Laravel\Scout\Searchable;
use App\Models\BaseModel;
use App\Models\Mid\Attachment;
use App\Models\Master\Vehicle;

class VW_Vehicle extends BaseModel
{
    use Searchable;

    protected $table = 'vw_vehicle';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'license_plate' => $this->license_plate,
            'vehicle_company_number' => $this->vehicle_company_number,
        ];
    }

    public function attachment()
    {
        return $this->hasMany(Attachment::class, 'attachable_id', 'id')->where('attachable_type', Vehicle::class);
    }
}
