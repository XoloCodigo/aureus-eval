<?php

return [
    'navigation' => [
        'title' => 'Ver lista de precios de proveedor',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'success' => [
                    'title' => 'Precio de proveedor eliminado',
                    'body'  => 'El precio de proveedor ha sido eliminado correctamente.',
                ],

                'error' => [
                    'title' => 'No se pudo eliminar el precio de proveedor',
                    'body'  => 'El precio de proveedor no puede eliminarse porque está en uso actualmente.',
                ],
            ],
        ],
    ],
];
