<?php

return [
    'disk_path' => env('PANEL_DISK_PATH', '/'),
    'disk_label' => env('PANEL_DISK_LABEL', '/'),

    'warning_percent' => 80,
    'critical_percent' => 90,

    'projects_path' => env('PANEL_PROJECTS_PATH', '/home/mufarizal/projects'),
    'port_range' => [
        'min' => 21000,
        'max' => 21999
    ],
    'cloudflare' => [
        'token' => env('CLOUDFLARE_API_TOKEN'),
        'account_id' => env('CLOUDFLARE_ACCOUNT_ID'),
        'tunnel_id' => env('CLOUDFLARE_TUNNEL_ID'),
        'protected_hostnames' => [
            'panel-server.mufarizal.my.id',
            'ai-server.mufarizal.my.id'
        ],
    ]
];
