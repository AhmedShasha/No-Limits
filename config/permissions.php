<?php

return [
    'permissions' => [
        'maintenance'         => ['f'],
        'translation'         => ['f'],
        'language'            => ['f'],
        'country'             => ['f'],
        'currency'            => ['f'],
        'menus'               => ['f'],
        'backup'              => ['f'],
        'general'             => ['f'],
        'slider'              => ['f'],
        'admin'               => ['c', 'r', 'd', 'u'],
        'role'                => ['c', 'r', 'd', 'u'],
        'tag'                 => ['c', 'r', 'd', 'u'],
        'category'            => ['c', 'r', 'd', 'u', 're', 'fd'],
        'brand'               => ['c', 'r', 'd', 'u', 're', 'fd'],
        'product'             => ['c', 'r', 'd', 'u', 're', 'fd'],
        'attribute'           => ['c', 'r', 'd', 'u', 're', 'fd'],
        'attribute-options'   => ['c', 'r', 'd', 'u', 're', 'fd'],
        'review'              => ['r', 'd', 'u'],
        'vendor'              => ['r', 'd', 'u'],
        'tax'                 => ['r', 'c'],
        'message'             => ['r', 'd'],
        'user'                => ['r', 'd'],
        'order'               => ['r', 'd', 'u'],
        'cart'                => ['r', 'c', 'u', 'd'],
        'promotion'           => ['r', 'c', 'u', 'd'],
        'marketer'            => ['r', 'u', 'd'],
        'commission'          => ['r', 'd'],
        'coupon'              => ['r', 'c', 'u', 'd'],
        'payout'              => ['r', 'u', 'c', 'd'],
        'flash-sale'          => ['r', 'u'],
    ],
    'mapper' => [
        'f'  => 'full_management',
        'c'  => 'create',
        'r'  => 'read',
        'd'  => 'delete',
        'u'  => 'update',
        're' => 'restore',
        'fd' => 'force_delete',
    ],
    'roles' => [
        'developer',
        'administrator',
        \App\Models\Core\Role::MARKETER_ROLE
    ],

    'stop' => [
       // 'brand'
    ]
];
