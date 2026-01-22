<?php

namespace App\Traits;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

use Genie;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Hidehalo\Nanoid\Client as NanoIdClient;
use Illuminate\Support\Facades\Log;

trait TableTrait
{
    public static function boot() {
        parent::boot();

        $uid = Genie::getUID();

        static::creating(function (Model $model) use ($uid) {

            $hasColumn = $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'created_by');

            if (!$model->getKey()) {
                $nanoId = new NanoIdClient();
                $model->{$model->getKeyName()} = $nanoId->generateId($size = 16);
            }

            if($hasColumn){
                $model->created_by = $uid ? $uid : null;
                $model->created_at = Carbon::now()->format('Y-m-d H:i:s');
            }
        });

        static::updating(function (Model $model) use ($uid) {

            $route = Route::currentRouteName();
            if ($route != 'verifyuser'){

                $hasColumn = $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'updated_by');

                if($hasColumn){
                    $model->updated_by = $uid;
                    $model->updated_at = Carbon::now()->format('Y-m-d H:i:s');
                }
            }
        });

        static::deleted(function (Model $model) use ($uid) {

            $hasColumn = $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'deleted_by');
            if($hasColumn){
                $model->deleted_by = $uid;
                $model->save();
            }

        });

    }
}