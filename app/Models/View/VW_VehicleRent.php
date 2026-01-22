<?php

namespace App\Models\View;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Laravel\Scout\Searchable;
use App\Models\BaseModel;
use App\Models\Mid\Attachment;
use App\Models\View\VW_Vehicle;
use App\Models\Transaction\VehicleRent;
use Carbon\Carbon;

class VW_VehicleRent extends BaseModel
{
    use Searchable;

    protected $table = 'vw_vehicle_rent';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function toSearchableArray() {
        return [
            'spk_number' => $this->spk_number,
            'fuel_type' => $this->fuel_type,
            'vehicle_type' => $this->vehicle_type,
            'vehicle_merk' => $this->vehicle_merk,
            'vehicle_model' => $this->vehicle_model,
            'vendor_name' => $this->vendor_name,
            'license_plate' => $this->license_plate,
            'vehicle_company_number' => $this->vehicle_company_number,
            'location' => $this->location,
            'work_unit_code' => $this->work_unit_code,
            'work_unit_name' => $this->work_unit_name,
        ];
    }

    public function scopeEndingThisYear($query)
    {
        return $query->whereYear('end_rent', Carbon::now()->year);
    }

    public function scopeAverageContractDuration($query)
    {
        return $query->selectRaw('ROUND(AVG(DATEDIFF(end_rent, start_rent)) / 365.25, 2) as avg_years')->value('avg_years');
    }

    public function vehicle()
    {
        return $this->belongsTo(VW_Vehicle::class, 'vehicle_id');
    }

    public function attachment()
    {
        return $this->hasMany(Attachment::class, 'attachable_id', 'id')->where('attachable_type', VehicleRent::class);
    }
}
