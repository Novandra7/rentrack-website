<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
// use App\Traits\NotifyWhenStatusChanged;

class FuelType extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    use Searchable;
    // use NotifyWhenStatusChanged;

    protected $table = 'ms_fuel_type';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'fuel_type' => $this->fuel_type,
        ];
    }

}
