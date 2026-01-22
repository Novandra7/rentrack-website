<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Scout\Searchable;
use App\Traits\TableTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Master\WorkUnit;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles, TableTrait;
    use Searchable;

    protected $guardName = 'web';
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function guardName()
    {
        return "web";
    }

    public function toSearchableArray()
    {
        return [
            'name' => $this->name,
            'username' => $this->username,
        ];
    }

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

    public function scopeActive($query)
    {
        if ($query->getQuery()->joins) {
            return $query->whereNull("{$this->getTable()}.deleted_at");
        }

        return $query->whereNull('deleted_at');
    }

    public function scopeWithRelations($query, $relations)
    {
        return $query->with($this->defaultRelations ?? ($relations ?? []));
    }

    public function workunit(): BelongsTo
    {
        return $this->belongsTo(WorkUnit::class, 'work_unit_id', 'id');
    }
}
