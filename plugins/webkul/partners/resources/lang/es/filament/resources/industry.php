<?php

return [
    'form' => [
        'name'      => 'Nombre',
        'full-name' => 'Nombre completo',
    ],

    'table' => [
        'columns' => [
            'name'       => 'Nombre',
            'full-name'  => 'Nombre completo',
            'created-at' => 'Creado el',
            'updated-at' => 'Actualizado el',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Industria actualizada',
                    'body'  => 'La industria ha sido actualizada correctamente.',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Industria restaurada',
                    'body'  => 'La industria ha sido restaurada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Industria eliminada',
                    'body'  => 'La industria ha sido eliminada correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Industria eliminada permanentemente',
                    'body'  => 'La industria ha sido eliminada permanentemente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Industrias restauradas',
                    'body'  => 'Las industrias han sido restauradas correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Industrias eliminadas',
                    'body'  => 'Las industrias han sido eliminadas correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Industrias eliminadas permanentemente',
                    'body'  => 'Las industrias han sido eliminadas permanentemente.',
                ],
            ],
        ],
    ],
];
