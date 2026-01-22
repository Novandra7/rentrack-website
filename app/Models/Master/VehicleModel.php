<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
use App\Traits\NotifyWhenStatusChanged;

class VehicleModel extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    use Searchable;

    protected $table = 'ms_vehicle_model';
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
