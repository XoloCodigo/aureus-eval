<?php

return [
    'header-actions' => [
        'print' => [
            'label' => 'Imprimir',
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => 'Orden eliminada',
                    'body'  => 'La orden ha sido eliminada correctamente.',
                ],

                'error' => [
                    'title' => 'No se pudo eliminar la orden',
                    'body'  => 'La orden no puede eliminarse porque está en uso actualmente.',
                ],
            ],
        ],
    ],
];
