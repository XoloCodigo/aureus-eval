<?php

return [
    'form' => [
        'name'  => 'Nombre',
        'color' => 'Color',
    ],

    'table' => [
        'columns' => [
            'name'       => 'Nombre',
            'color'      => 'Color',
            'created-at' => 'Creado el',
            'updated-at' => 'Actualizado el',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Etiqueta actualizada',
                    'body'  => 'La etiqueta ha sido actualizada correctamente.',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Etiqueta restaurada',
                    'body'  => 'La etiqueta ha sido restaurada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Etiqueta eliminada',
                    'body'  => 'La etiqueta ha sido eliminada correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Etiqueta eliminada permanentemente',
                    'body'  => 'La etiqueta ha sido eliminada permanentemente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Etiquetas restauradas',
                    'body'  => 'Las etiquetas han sido restauradas correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Etiquetas eliminadas',
                    'body'  => 'Las etiquetas han sido eliminadas correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Etiquetas eliminadas permanentemente',
                    'body'  => 'Las etiquetas han sido eliminadas permanentemente.',
                ],
            ],
        ],
    ],
];
