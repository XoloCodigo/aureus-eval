<?php

return [
    'label' => 'Cancelar',

    'action' => [
        'notification' => [
            'warning' => [
                'receipts' => [
                    'title' => 'No se puede cancelar la orden',
                    'body'  => 'La orden no puede cancelarse porque tiene recepciones que ya están realizadas.',
                ],

                'bills' => [
                    'title' => 'No se puede cancelar la orden',
                    'body'  => 'La orden no puede cancelarse. Primero debe cancelar sus facturas de proveedor relacionadas.',
                ],
            ],

            'success' => [
                'title' => 'Orden cancelada',
                'body'  => 'La orden ha sido cancelada correctamente.',
            ],
        ],
    ],
];
