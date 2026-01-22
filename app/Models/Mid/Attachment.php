<?php

namespace App\Models\Mid;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;
use Laravel\Scout\Searchable;
use App\Traits\NotifyWhenStatusChanged;

class Attachment extends BaseModel implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'md_attachment';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function attachable()
    {
        return $this->morphTo();
    }

}
