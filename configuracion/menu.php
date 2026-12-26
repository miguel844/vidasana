<?php

return [
    [
        'nombre' => 'Panel',
        'ruta' => '/panel',
        'icono' => 'monitor-activity',
        'roles' => ['ADMIN', 'NUTRICIONISTA', 'PACIENTE']
    ],
    [
        'nombre' => 'Usuarios',
        'ruta' => '/usuarios',
        'icono' => 'users',
        'roles' => ['ADMIN']
    ],
    [
        'nombre' => 'Pacientes',
        'ruta' => '/pacientes',
        'icono' => 'user',
        'roles' => ['ADMIN', 'NUTRICIONISTA']
    ],
    [
        'nombre' => 'Nutricionistas',
        'ruta' => '/nutricionistas',
        'icono' => 'stethoscope',
        'roles' => ['ADMIN']
    ],
    [
        'nombre' => 'Citas',
        'ruta' => '/citas',
        'icono' => 'calendar-days',
        'roles' => ['ADMIN', 'NUTRICIONISTA', 'PACIENTE']
    ],
    [
        'nombre' => 'Planes nutricionales',
        'ruta' => '/planes',
        'icono' => 'book-open-text',
        'roles' => ['ADMIN', 'NUTRICIONISTA', 'PACIENTE']
    ],
    [
        'nombre' => 'Alimentos',
        'ruta' => '/alimentos',
        'icono' => 'apple',
        'roles' => ['ADMIN', 'NUTRICIONISTA']
    ]
];