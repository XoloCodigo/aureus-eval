<?php

return [
    'table' => [
        'columns' => [
            'reference'         => 'Referencia',
            'total-amount'      => 'Monto total',
            'confirmation-date' => 'Fecha de confirmación',
            'status'            => 'Estado',
        ],
    ],

    'infolist' => [
        'settings' => [
            'entries' => [
                'buyer' => 'Comprador',
            ],

            'actions' => [
                'accept' => [
                    'label' => 'Aceptar',

                    'notification' => [
                        'title' => 'Cotización aceptada',
                        'body'  => 'La solicitud de cotización ha sido confirmada correctamente.',
                    ],

                    'message' => [
                        'body' => 'La solicitud de cotización ha sido confirmada por el proveedor.',
                    ],
                ],

                'decline' => [
                    'label' => 'Rechazar',

                    'notification' => [
                        'title' => 'Cotización rechazada',
                        'body'  => 'La solicitud de cotización ha sido rechazada correctamente.',
                    ],

                    'message' => [
                        'body' => 'La solicitud de cotización ha sido rechazada por el proveedor.',
                    ],
                ],

                'print' => [
                    'label' => 'Descargar/Imprimir',
                ],
            ],
        ],

        'general' => [
            'entries' => [
                'purchase-order'        => 'Orden de compra #:id',
                'quotation'             => 'Solicitud de cotización #:id',
                'order-date'            => 'Fecha de la orden',
                'from'                  => 'De',
                'confirmation-date'     => 'Fecha de confirmación',
                'receipt-date'          => 'Fecha de recepción',
                'products'              => 'Productos',
                'untaxed-amount'        => 'Monto sin impuestos',
                'tax-amount'            => 'Monto de impuestos',
                'total'                 => 'Total',
                'communication-history' => 'Historial de comunicación',
            ],
        ],
    ],
];
