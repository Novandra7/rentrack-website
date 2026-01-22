<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class NotificationLogs extends Model
{
    use HasUlids;

    protected $table = 'notification_logs';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'payload' => 'array',
    ];
}
