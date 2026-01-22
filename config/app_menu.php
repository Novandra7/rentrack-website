<?php

return [

    [
        'type' => 'divider',
        'title' => 'DASHBOARDS',
        'roles' => [],
        'permission' => [],
        'children' => [
            [
                'type' => 'link',
                'title' => 'Dashboard',
                'route' => 'app.dashboard',
                'icon' => 'home',
                'active' => ['app.dashboard'],
                'roles' => [],
                'permission' => [],
            ],
        ],
    ],

    [
        'type' => 'divider',
        'title' => 'MASTER DATA',
        'roles' => [],
        'permission' => [],
        'children' => [
            [
                'type' => 'link',
                'title' => 'Fuel Type',
                'route' => 'app.fuel-type.index',
                'icon' => 'fuel',
                'active' => ['app.fuel-type.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Location',
                'route' => 'app.location.index',
                'icon' => 'map-pin',
                'active' => ['app.location.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Vehicle Merk',
                'route' => 'app.vehicle-merk.index',
                'icon' => 'star',
                'active' => ['app.vehicle-merk.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Vehicle Model',
                'route' => 'app.vehicle-model.index',
                'icon' => 'puzzle',
                'active' => ['app.vehicle-model.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Vehicle Type',
                'route' => 'app.vehicle-type.index',
                'icon' => 'car-front',
                'active' => ['app.vehicle-type.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Vehicle',
                'route' => 'app.vehicle.index',
                'icon' => 'car',
                'active' => ['app.vehicle.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Vendor',
                'route' => 'app.vendor.index',
                'icon' => 'heart-handshake',
                'active' => ['app.vendor.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Work Unit',
                'route' => 'app.work-unit.index',
                'icon' => 'building-2',
                'active' => ['app.work-unit.index'],
                'roles' => [],
                'permission' => [],
            ],
        ],
    ],

    [
        'type' => 'divider',
        'title' => 'TRANSACTION',
        'roles' => [],
        'permission' => [],
        'children' => [
            [
                'type' => 'link',
                'title' => 'Vehicle Rent',
                'route' => 'app.vehicle-rent.index',
                'icon' => 'book-marked',
                'active' => ['app.vehicle-rent.index'],
                'roles' => [],
                'permission' => [],
            ],
        ],
    ],

    [
        'type' => 'divider',
        'title' => 'USER & ACCESS CONTROL',
        'roles' => [],
        'permission' => [],
        'children' => [
            [
                'type' => 'link',
                'title' => 'Permission',
                'route' => 'app.permission.index', // kamu bisa ubah jika memang rute belum ada
                'icon' => 'shield-check',
                'active' => ['app.permission.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'Role',
                'route' => 'app.role.index', // kamu bisa ubah jika memang rute belum ada
                'icon' => 'user-check',
                'active' => ['app.role.index'],
                'roles' => [],
                'permission' => [],
            ],
            [
                'type' => 'link',
                'title' => 'User',
                'route' => 'app.user.index', // ubah sesuai naming route di Laravel-mu
                'icon' => 'users',
                'active' => ['app.user.index'],
                'roles' => [],
                'permission' => [],
            ],
        ],
    ],

];
