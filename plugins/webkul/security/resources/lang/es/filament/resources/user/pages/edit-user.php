<?php

return [
    'notification' => [
        'title' => 'Usuario actualizado',
        'body'  => 'El usuario ha sido actualizado correctamente.',
    ],

    'header-actions' => [
        'change-password' => [
            'label' => 'Cambiar contraseña',

            'notification' => [
                'title' => 'Contraseña cambiada',
                'body'  => 'La contraseña ha sido cambiada correctamente.',
            ],

            'form' => [
                'new-password'         => 'Nueva contraseña',
                'confirm-new-password' => 'Confirmar nueva contraseña',
            ],
        ],

        'delete' => [
            'notification' => [
                'title' => 'Usuario eliminado',
                'body'  => 'El usuario ha sido eliminado correctamente.',
                'error' => [
                    'title' => 'No se pudo eliminar el usuario',
                    'body'  => 'Este es un usuario predeterminado o no puede eliminarse a sí mismo.',
                ],
            ],
        ],
    ],
];
