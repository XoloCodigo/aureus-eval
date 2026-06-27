<?php

return [
    'notification' => [
        'title' => 'Orden actualizada',
        'body'  => 'La orden ha sido actualizada correctamente.',
    ],

    'header-actions' => [
        'confirm' => [
            'label' => 'Confirmar',
        ],

        'close' => [
            'label' => 'Cerrar',
        ],

        'cancel' => [
            'label' => 'Cancelar',
        ],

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
