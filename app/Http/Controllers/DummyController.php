<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Master\Users;
use App\Models\User;
use App\Models\UserNotification;

use App\Models\Role;
use App\Models\Permission;

use DB;
use DateTime;
class DummyController extends Controller
{
    public function index(){

        $role = Role::create(['name' => 'superadmin']);
        $permission = Permission::create(['name' => 'add articles']);

        $role->givePermissionTo($permission);

        $user = new User();
        $user->name = 'Superadmin';
        $user->username = 'aaa';
        $user->email = 'admin@deltapx.com';
        $user->password = bcrypt('aaa');
        $user->save();

        $user->assignRole($role);

        // $role = Role::where('name', 'superadmin')->first();
        // $role->givePermissionTo('add articles');
        // dd(DB::connection('mongodb')->getPdo());

        // UserNotification::create([
        //     'sender' => null,
        //     'senderName' => "System",
        //     'receiver' => "CsXYTpBt_6O5",
        //     'receiverName' => "Superadmin",
        //     'category' => "important",
        //     'sent_at' => date('Y-m-d H:i:s'),
        //     'topic' => 'notification',
        //     'title' => 'Dummy notification',
        //     'isRead' => false,
        //     'detail' => [
        //         'url' => "http://localhost:8000/app/fueltype",
        //         'refId' => "13AcyLXFWkjWALYW",
        //         'message' => "New Fuel type has inserted from user",
        //     ]
        // ]);
        // $datetime = new DateTime("2025-02-26T10:30:03.318000Z");
        // $isoDateString = $datetime->format("Y-m-d\TH:i:s.v\Z");
        // // dd($datetime);

        // dd(UserNotification::where('sent_at', '>', $datetime)->get());

        return view('index');
    }
}
