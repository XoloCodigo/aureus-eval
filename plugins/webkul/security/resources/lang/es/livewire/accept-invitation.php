<?php

return [
    'header' => [
        'sub-heading' => [
            'accept-invitation' => 'Aceptar invitación',
        ],
    ],

    'title' => 'Registro',

    'heading' => 'Crear cuenta',

    'actions' => [

        'login' => [
            'before' => 'o',
            'label'  => 'inicia sesión en tu cuenta',
        ],

    ],

    'form' => [

        'email' => [
            'label' => 'Correo electrónico',
        ],

        'name' => [
            'label' => 'Nombre',
        ],

        'password' => [
            'label'                => 'Contraseña',
            'validation_attribute' => 'contraseña',
        ],

        'password_confirmation' => [
            'label' => 'Confirmar contraseña',
        ],

        'actions' => [

            'register' => [
                'label' => 'Crear cuenta',
            ],

        ],

    ],

    'notifications' => [

        'throttled' => [
            'title' => 'Demasiados intentos de registro',
            'body'  => 'Inténtalo de nuevo en :seconds segundos.',
        ],

    ],

];
