<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class UserNotification extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'user_notification';
    protected $table = 'user_notification';

    protected $guarded = [];

}

