<?php

return [
    'tabs' => [
        'all'      => 'Todos los usuarios',
        'archived' => 'Usuarios archivados',
    ],

    'header-actions' => [
        'invite' => [
            'title' => 'Invitar usuario',
            'modal' => [
                'submit-action-label' => 'Invitar usuario',
            ],
            'form' => [
                'email' => 'Correo electrónico',
            ],
            'notification' => [
                'success' => [
                    'title' => 'Usuario invitado',
                    'body'  => 'El usuario ha sido invitado correctamente',
                ],
                'error' => [
                    'title' => 'Falló la invitación del usuario',
                    'body'  => 'El sistema encontró un error inesperado al intentar enviar la invitación del usuario.',
                ],

                'default-company-error' => [
                    'title' => 'Empresa predeterminada no configurada',
                    'body'  => 'Configure la empresa predeterminada desde la configuración antes de invitar a un usuario.',
                ],
            ],
        ],

        'create' => [
            'label' => 'Nuevo usuario',
        ],
    ],
];
