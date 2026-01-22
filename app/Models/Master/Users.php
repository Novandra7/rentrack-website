<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Scout\Searchable;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use App\Traits\TableTrait;

class Users extends Authenticatable implements Auditable
{
    use TableTrait;
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;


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

    public function scopeActive($query) {
        if ($query->getQuery()->joins) {
            return $query->whereNull("{$this->getTable()}.deleted_at");
        }

        return $query->whereNull('deleted_at');
    }


    public function guardName(){
        return "web";
    }

    public function toSearchableArray() {
        return [
            'name' => $this->name,
            'username' => $this->username,
        ];
    }
}
