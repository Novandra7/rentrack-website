<?php

namespace App\Models\View;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Laravel\Scout\Searchable;
use App\Models\BaseModel;


class VW_VehicleModel extends BaseModel
{
    use Searchable;

    protected $table = 'vw_vehicle_model';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'vehicle_model' => $this->vehicle_model,
        ];
    }
}
