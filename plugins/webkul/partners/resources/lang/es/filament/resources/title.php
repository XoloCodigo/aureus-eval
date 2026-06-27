<?php

return [
    'form' => [
        'name'       => 'Nombre',
        'short-name' => 'Nombre corto',
    ],

    'table' => [
        'columns' => [
            'name'       => 'Nombre',
            'short-name' => 'Nombre corto',
            'created-at' => 'Creado el',
            'updated-at' => 'Actualizado el',
        ],

        'filters' => [
            'creator' => 'Creado por',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Título actualizado',
                    'body'  => 'El título ha sido actualizado correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Título eliminado',
                    'body'  => 'El título ha sido eliminado correctamente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => 'Títulos eliminados',
                    'body'  => 'Los títulos han sido eliminados correctamente.',
                ],
            ],
        ],
    ],
];
