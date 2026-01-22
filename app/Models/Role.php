<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Role as SpatieRole;
use Hidehalo\Nanoid\Client as NanoIdClient;

class Role extends SpatieRole
{
    // use HasUuids;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // dd($model->getKey());
            if (! $model->getKey()) {
                $nanoId = new NanoIdClient();
                $model->{$model->getKeyName()} = $nanoId->generateId($size = 16);
            }
        });
    }
}
