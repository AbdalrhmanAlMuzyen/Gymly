<?php

return [


    'guards' => [
        "admin"=>[
            "driver"=>"jwt",
            "provider"=>"admins"
        ],
    ],

    

    'providers' => [
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

];
