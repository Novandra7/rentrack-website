<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\TableTrait;

class BaseModel extends Model
{
    use TableTrait;

    public function scopeWithPerformer($query)
    {
        return $query->leftJoin('users as creator', "{$this->getTable()}.created_by", '=', 'creator.id')
            ->leftJoin('users as updater', "{$this->getTable()}.updated_by", '=', 'updater.id')
            ->leftJoin('users as deleter', "{$this->getTable()}.deleted_by", '=', 'deleter.id')
            ->select(
                "{$this->getTable()}.*",
                'creator.name as created_by_name',
                'updater.name as updated_by_name',
                'deleter.name as deleted_by_name'
            );
    }

    public function scopeActive($query) {
        if ($query->getQuery()->joins) {
            return $query->whereNull("{$this->getTable()}.deleted_at");
        }

        return $query->whereNull('deleted_at');
    }

    public function scopeWithRelations($query, $relations) {
        return $query->with($this->defaultRelations ?? ($relations ?? []));
    }

}