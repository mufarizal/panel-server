<?php

return [
    'disk_path' => env('PANEL_DISK_PATH', '/'),
    'disk_label' => env('PANEL_DISK_LABEL', '/'),

    'warning_percent' => 80,
    'critical_percent' => 90,

    'projects_path' => env('PANEL_PROJECTS_PATH', 'home/mufarizal/projects'),
    'port_range' => [
        'min' => 21000,
        'max' => 21999
    ],
];
