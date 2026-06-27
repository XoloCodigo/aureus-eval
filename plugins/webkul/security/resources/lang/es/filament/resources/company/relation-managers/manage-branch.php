<?php

return [
    'form' => [
        'tabs' => [
            'general-information' => [
                'title' => 'Información general',

                'sections' => [
                    'branch-information' => [
                        'title' => 'Información de la sucursal',

                        'fields' => [
                            'company-name'                => 'Nombre de la empresa',
                            'registration-number'         => 'Número de registro',
                            'tax-id'                      => 'RFC',
                            'tax-id-tooltip'              => 'El RFC es un identificador único de tu empresa.',
                            'color'                       => 'Color',
                            'company-id'                  => 'ID de la empresa',
                            'company-id-tooltip'          => 'El ID de la empresa es un identificador único de tu empresa.',
                        ],
                    ],

                    'branding' => [
                        'title'  => 'Identidad de marca',
                        'fields' => [
                            'branch-logo' => 'Logo de la sucursal',
                        ],
                    ],
                ],
            ],

            'address-information' => [
                'title' => 'Información de dirección',

                'sections' => [
                    'address-information' => [
                        'title' => 'Información de dirección',

                        'fields' => [
                            'street1'                => 'Calle 1',
                            'street2'                => 'Calle 2',
                            'city'                   => 'Ciudad',
                            'zip'                    => 'Código postal',
                            'country'                => 'País',
                            'country-currency-name'  => 'Nombre de la moneda',
                            'country-phone-code'     => 'Código telefónico',
                            'country-code'           => 'Nombre corto',
                            'country-name'           => 'Nombre del país',
                            'country-state-required' => 'Estado requerido',
                            'country-zip-required'   => 'Código postal requerido',
                            'country-create'         => 'Crear país',
                            'state'                  => 'Estado',
                            'state-name'             => 'Nombre del estado',
                            'state-code'             => 'Código del estado',
                            'zip-code'               => 'Código postal',
                            'state-create'           => 'Crear estado',
                        ],
                    ],

                    'additional-information' => [
                        'title' => 'Información adicional',

                        'fields' => [
                            'default-currency'        => 'Moneda predeterminada',
                            'currency-name'           => 'Nombre de la moneda',
                            'currency-full-name'      => 'Nombre completo de la moneda',
                            'currency-symbol'         => 'Símbolo de la moneda',
                            'currency-iso-numeric'    => 'ISO numérico de la moneda',
                            'currency-decimal-places' => 'Decimales de la moneda',
                            'currency-rounding'       => 'Redondeo de la moneda',
                            'currency-status'         => 'Estado de la moneda',
                            'currency-create'         => 'Crear moneda',
                            'company-foundation-date' => 'Fecha de fundación de la empresa',
                            'status'                  => 'Estado',
                        ],
                    ],
                ],
            ],

            'contact-information' => [
                'title' => 'Información de contacto',

                'sections' => [
                    'contact-information' => [
                        'title' => 'Información de contacto',

                        'fields' => [
                            'email-address' => 'Correo electrónico',
                            'phone-number'  => 'Teléfono',
                            'mobile-number' => 'Teléfono',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'logo'                 => 'Logo',
            'company-name'         => 'Nombre de la sucursal',
            'branches'             => 'Sucursales',
            'email'                => 'Correo electrónico',
            'city'                 => 'Ciudad',
            'country'              => 'País',
            'currency'             => 'Moneda',
            'status'               => 'Estado',
            'created-at'           => 'Creado el',
            'updated-at'           => 'Actualizado el',
        ],

        'groups' => [
            'company-name' => 'Nombre de la sucursal',
            'city'         => 'Ciudad',
            'country'      => 'País',
            'state'        => 'Estado',
            'email'        => 'Correo electrónico',
            'phone'        => 'Teléfono',
            'currency'     => 'Moneda',
            'created-at'   => 'Creado el',
            'updated-at'   => 'Actualizado el',
        ],

        'filters' => [
            'trashed' => 'Eliminados',
            'status'  => 'Estado',
            'country' => 'País',
        ],

        'header-actions' => [
            'create' => [
                'notification' => [
                    'title' => 'Sucursal creada',
                    'body'  => 'La sucursal ha sido creada correctamente.',
                ],
            ],
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Sucursal actualizada',
                    'body'  => 'La sucursal ha sido actualizada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Sucursal eliminada',
                    'body'  => 'La sucursal ha sido eliminada correctamente.',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Sucursal restaurada',
                    'body'  => 'La sucursal ha sido restaurada correctamente.',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Sucursales restauradas',
                    'body'  => 'Las sucursales han sido restauradas correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Sucursales eliminadas',
                    'body'  => 'Las sucursales han sido eliminadas correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Sucursales eliminadas permanentemente',
                    'body'  => 'Las sucursales han sido eliminadas permanentemente.',
                ],
            ],
        ],
    ],

    'infolist' => [
        'tabs' => [
            'general-information' => [
                'title' => 'Información general',

                'sections' => [
                    'branch-information' => [
                        'title' => 'Información de la sucursal',

                        'entries' => [
                            'company-name'                => 'Nombre de la empresa',
                            'registration-number'         => 'Número de registro',
                            'registration-number-tooltip' => 'El RFC es un identificador único de tu empresa.',
                            'color'                       => 'Color',
                        ],
                    ],

                    'branding' => [
                        'title'   => 'Identidad de marca',
                        'entries' => [
                            'branch-logo' => 'Logo de la sucursal',
                        ],
                    ],
                ],
            ],

            'address-information' => [
                'title' => 'Información de dirección',

                'sections' => [
                    'address-information' => [
                        'title' => 'Información de dirección',

                        'entries' => [
                            'street1'                => 'Calle 1',
                            'street2'                => 'Calle 2',
                            'city'                   => 'Ciudad',
                            'zip'                    => 'Código postal',
                            'country'                => 'País',
                            'country-currency-name'  => 'Nombre de la moneda',
                            'country-phone-code'     => 'Código telefónico',
                            'country-code'           => 'Nombre corto',
                            'country-name'           => 'Nombre del país',
                            'country-state-required' => 'Estado requerido',
                            'country-zip-required'   => 'Código postal requerido',
                            'country-create'         => 'Crear país',
                            'state'                  => 'Estado',
                            'state-name'             => 'Nombre del estado',
                            'state-code'             => 'Código del estado',
                            'zip-code'               => 'Código postal',
                            'state-create'           => 'Crear estado',
                        ],
                    ],

                    'additional-information' => [
                        'title' => 'Información adicional',

                        'entries' => [
                            'default-currency'        => 'Moneda predeterminada',
                            'currency-name'           => 'Nombre de la moneda',
                            'currency-full-name'      => 'Nombre completo de la moneda',
                            'currency-symbol'         => 'Símbolo de la moneda',
                            'currency-iso-numeric'    => 'ISO numérico de la moneda',
                            'currency-decimal-places' => 'Decimales de la moneda',
                            'currency-rounding'       => 'Redondeo de la moneda',
                            'currency-status'         => 'Estado de la moneda',
                            'currency-create'         => 'Crear moneda',
                            'company-foundation-date' => 'Fecha de fundación de la empresa',
                            'status'                  => 'Estado',
                        ],
                    ],
                ],
            ],

            'contact-information' => [
                'title' => 'Información de contacto',

                'sections' => [
                    'contact-information' => [
                        'title' => 'Información de contacto',

                        'entries' => [
                            'email-address' => 'Correo electrónico',
                            'phone-number'  => 'Teléfono',
                            'mobile-number' => 'Teléfono',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
