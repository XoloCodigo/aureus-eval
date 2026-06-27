<?php

return [
    'navigation' => [
        'group' => 'Bancos',
        'title' => 'Cuentas bancarias',
    ],

    'form' => [
        'account-number'     => 'Número de cuenta',
        'bank'               => 'Banco',
        'account-holder'     => 'Titular de la cuenta',
        'can-send-money'     => 'Puede enviar dinero',
    ],

    'table' => [
        'columns' => [
            'account-number' => 'Número de cuenta',
            'bank'           => 'Banco',
            'account-holder' => 'Titular de la cuenta',
            'send-money'     => 'Puede enviar dinero',
            'created-at'     => 'Creado el',
            'updated-at'     => 'Actualizado el',
            'deleted-at'     => 'Eliminado el',
        ],

        'filters' => [
            'bank'           => 'Banco',
            'account-holder' => 'Titular de la cuenta',
            'creator'        => 'Creador',
            'can-send-money' => 'Puede enviar dinero',
        ],

        'groups' => [
            'bank'               => 'Banco',
            'can-send-money'     => 'Puede enviar dinero',
            'created-at'         => 'Creado el',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Cuenta bancaria actualizada',
                    'body'  => 'La cuenta bancaria ha sido actualizada correctamente.',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Cuenta bancaria restaurada',
                    'body'  => 'La cuenta bancaria ha sido restaurada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Cuenta bancaria eliminada',
                    'body'  => 'La cuenta bancaria ha sido eliminada correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Cuenta bancaria eliminada permanentemente',
                    'body'  => 'La cuenta bancaria ha sido eliminada permanentemente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Cuentas bancarias restauradas',
                    'body'  => 'Las cuentas bancarias han sido restauradas correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Cuentas bancarias eliminadas',
                    'body'  => 'Las cuentas bancarias han sido eliminadas correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Cuentas bancarias eliminadas permanentemente',
                    'body'  => 'Las cuentas bancarias han sido eliminadas permanentemente.',
                ],
            ],
        ],
    ],
];
