<?php

return [
    'title' => 'Equipos',

    'navigation' => [
        'title' => 'Equipos',
        'group' => 'Configuración',
    ],

    'form' => [
        'fields' => [
            'name' => 'Nombre',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => 'Nombre',
            'created-by' => 'Creado por',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Equipo actualizado',
                    'body'  => 'El equipo ha sido actualizado correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Equipo eliminado',
                    'body'  => 'El equipo ha sido eliminado correctamente.',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => 'Equipos creados',
                    'body'  => 'Los equipos han sido creados correctamente.',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'entries' => [
                'name'          => 'Nombre',
                'job-title'     => 'Puesto',
                'work-email'    => 'Correo electrónico de trabajo',
                'work-mobile'   => 'Celular de trabajo',
                'work-phone'    => 'Teléfono de trabajo',
                'manager'       => 'Gerente',
                'department'    => 'Departamento',
                'job-position'  => 'Puesto de trabajo',
                'team-tags'     => 'Etiquetas del equipo',
                'coach'         => 'Coach',
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name' => 'Nombre',
        ],
    ],
];
