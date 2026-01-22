<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
use App\Traits\NotifyWhenStatusChanged;

class WorkUnit extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    use Searchable;

    protected $table = 'ms_work_unit';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'work_unit_name' => $this->work_unit_name,
            'work_unit_code' => $this->work_unit_code,
        ];
    }

}
