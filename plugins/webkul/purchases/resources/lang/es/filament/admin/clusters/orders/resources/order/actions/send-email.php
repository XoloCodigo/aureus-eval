<?php

return [
    'label'        => 'Enviar por correo electrónico',
    'resend-label' => 'Reenviar por correo electrónico',

    'form' => [
        'fields' => [
            'to'      => 'Para',
            'subject' => 'Asunto',
            'message' => 'Mensaje',
        ],
    ],

    'action' => [
        'notification' => [
            'success' => [
                'title' => 'Correo enviado',
                'body'  => 'El correo electrónico ha sido enviado correctamente.',
            ],
        ],
    ],
];
