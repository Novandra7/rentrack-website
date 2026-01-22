<?php

namespace App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
use App\Traits\NotifyWhenStatusChanged;
use App\Models\Mid\Attachment;
use Carbon\Carbon;

class VehicleRent extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    use Searchable;

    protected $table = 'tr_vehicle_rent';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray()
    {
        return [
            'spk_number' => $this->spk_number
        ];
    }

    public function scopeEndingThisYear($query)
    {
        return $query->whereYear('end_rent', Carbon::now()->year);
    }

    public function scopeAverageContractDuration($query)
    {
        return $query->selectRaw('ROUND(AVG(DATEDIFF(end_rent, start_rent)) / 365.25, 2) as avg_years')->value('avg_years') ?? '-';
    }

    public function attachment()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}
