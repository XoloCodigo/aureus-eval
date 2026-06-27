<?php

return [
    'form' => [
        'partner' => 'Contacto',
        'name'    => 'Nombre',
        'email'   => 'Correo electrónico',
        'phone'   => 'Teléfono',
        'mobile'  => 'Celular',
        'type'    => 'Tipo',
        'address' => 'Dirección',
        'city'    => 'Ciudad',
        'street1' => 'Calle 1',
        'street2' => 'Calle 2',
        'state'   => 'Estado',
        'zip'     => 'Código postal',
        'code'    => 'Nombre corto',
        'country' => 'País',
    ],

    'table' => [
        'header-actions' => [
            'create' => [
                'label' => 'Agregar dirección',

                'notification' => [
                    'title' => 'Dirección creada',
                    'body'  => 'La dirección ha sido creada correctamente.',
                ],
            ],
        ],

        'columns' => [
            'type'    => 'Tipo',
            'name'    => 'Nombre del contacto',
            'address' => 'Dirección',
            'city'    => 'Ciudad',
            'street1' => 'Calle 1',
            'street2' => 'Calle 2',
            'state'   => 'Estado',
            'zip'     => 'Código postal',
            'country' => 'País',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Dirección actualizada',
                    'body'  => 'La dirección ha sido actualizada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Dirección eliminada',
                    'body'  => 'La dirección ha sido eliminada correctamente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => 'Direcciones eliminadas',
                    'body'  => 'Las direcciones han sido eliminadas correctamente.',
                ],
            ],
        ],
    ],
];
