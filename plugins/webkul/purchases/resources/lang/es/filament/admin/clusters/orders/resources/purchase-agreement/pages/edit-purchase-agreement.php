<?php

return [
    'notification' => [
        'title' => 'Acuerdo de compra actualizado',
        'body'  => 'El acuerdo de compra ha sido actualizado correctamente.',
    ],

    'header-actions' => [
        'confirm' => [
            'label' => 'Confirmar',
        ],

        'close' => [
            'label'        => 'Cerrar',
            'notification' => [
                'warning' => [
                    'title' => 'No se pudo cerrar el acuerdo de compra',
                    'body'  => 'No puede cerrar este acuerdo de compra porque algunas solicitudes de cotización relacionadas no están en estado Hecho o Cancelado.',
                ],
            ],
        ],

        'cancel' => [
            'label' => 'Cancelar',
        ],

        'print' => [
            'label' => 'Imprimir',
        ],

        'delete' => [
            'notification' => [
                'title' => 'Acuerdo de compra eliminado',
                'body'  => 'El acuerdo de compra ha sido eliminado correctamente.',
            ],
        ],
    ],
];
