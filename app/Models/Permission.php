<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Hidehalo\Nanoid\Client as NanoIdClient;

class Permission extends SpatiePermission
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
            // dd('xxmm');
            if (! $model->getKey()) {
                $nanoId = new NanoIdClient();
                $model->{$model->getKeyName()} = $nanoId->generateId($size = 16);
            }
        });
    }
}