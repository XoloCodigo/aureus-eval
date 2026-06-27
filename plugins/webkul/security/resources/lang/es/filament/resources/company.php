<?php

return [
    'title' => 'Empresas',

    'navigation' => [
        'title' => 'Empresas',
        'group' => 'Configuración',
    ],

    'global-search' => [
        'email' => 'Correo electrónico',
    ],

    'form' => [
        'sections' => [
            'company-information' => [
                'title'  => 'Información de la empresa',
                'fields' => [
                    'name'                  => 'Nombre de la empresa',
                    'registration-number'   => 'Número de registro',
                    'company-id'            => 'ID de empresa',
                    'tax-id'                => 'RFC',
                    'tax-id-tooltip'        => 'El RFC es un identificador único de tu empresa.',
                    'website'               => 'Sitio web',
                ],
            ],

            'address-information' => [
                'title'  => 'Información de dirección',

                'fields' => [
                    'street1'        => 'Calle 1',
                    'street2'        => 'Calle 2',
                    'city'           => 'Ciudad',
                    'zipcode'        => 'Código postal',
                    'country'        => 'País',
                    'currency-name'  => 'Nombre de la moneda',
                    'phone-code'     => 'Código telefónico',
                    'code'           => 'Nombre corto',
                    'country-name'   => 'Nombre del país',
                    'state-required' => 'Estado requerido',
                    'zip-required'   => 'Código postal requerido',
                    'create-country' => 'Crear país',
                    'state'          => 'Estado',
                    'state-name'     => 'Nombre del estado',
                    'state-code'     => 'Código del estado',
                    'create-state'   => 'Crear estado',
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
                    'company-foundation-date' => 'Fecha de fundación de la empresa',
                    'currency-create'         => 'Crear moneda',
                    'status'                  => 'Estado',
                ],
            ],

            'branding' => [
                'title'  => 'Identidad de marca',
                'fields' => [
                    'company-logo' => 'Logotipo de la empresa',
                    'color'        => 'Color',
                ],
            ],

            'contact-information' => [
                'title'  => 'Información de contacto',
                'fields' => [
                    'email'  => 'Correo electrónico',
                    'phone'  => 'Teléfono',
                    'mobile' => 'Teléfono',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'logo'         => 'Logotipo',
            'company-name' => 'Nombre de la empresa',
            'branches'     => 'Sucursales',
            'email'        => 'Correo electrónico',
            'city'         => 'Ciudad',
            'country'      => 'País',
            'currency'     => 'Moneda',
            'created-by'   => 'Creado por',
            'status'       => 'Estado',
            'created-at'   => 'Creado el',
            'updated-at'   => 'Actualizado el',
        ],

        'groups' => [
            'company-name' => 'Nombre de la empresa',
            'city'         => 'Ciudad',
            'country'      => 'País',
            'state'        => 'Estado',
            'email'        => 'Correo electrónico',
            'phone'        => 'Teléfono',
            'currency'     => 'Moneda',
            'created-by'   => 'Creado por',
            'created-at'   => 'Creado el',
            'updated-at'   => 'Actualizado el',
        ],

        'filters' => [
            'status'  => 'Estado',
            'country' => 'País',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Empresa editada',
                    'body'  => 'La empresa ha sido editada correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Empresa eliminada',
                    'body'  => 'La empresa ha sido eliminada correctamente.',

                    'default-company' => [
                        'title' => 'No se puede eliminar la empresa',
                        'body'  => 'Esta empresa está establecida como la empresa predeterminada en la configuración de Gestionar usuarios. Cambia la empresa predeterminada antes de eliminarla.',
                    ],
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Empresa restaurada',
                    'body'  => 'La empresa ha sido restaurada correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => 'Empresa eliminada permanentemente',
                        'body'  => 'La empresa ha sido eliminada permanentemente.',
                    ],
                    'error' => [
                        'title' => 'No se pudo eliminar la empresa',
                        'body'  => 'Esta empresa está asociada con registros existentes y no puede eliminarse.',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Empresas restauradas',
                    'body'  => 'Las empresas han sido restauradas correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Empresas eliminadas',
                    'body'  => 'Las empresas han sido eliminadas correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => 'Empresas eliminadas permanentemente',
                    'body'  => 'Las empresas han sido eliminadas permanentemente.',
                    'error' => [
                        'title' => 'No se pudieron eliminar las empresas',
                        'body'  => 'Una o más empresas están asociadas con registros existentes y no pueden eliminarse.',
                    ],
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => 'Empresas creadas',
                    'body'  => 'Las empresas han sido creadas correctamente.',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'company-information' => [
                'title'   => 'Información de la empresa',
                'entries' => [
                    'name'                  => 'Nombre de la empresa',
                    'registration-number'   => 'Número de registro',
                    'company-id'            => 'ID de empresa',
                    'tax-id'                => 'RFC',
                    'tax-id-tooltip'        => 'El RFC es un identificador único de tu empresa.',
                    'website'               => 'Sitio web',
                ],
            ],

            'address-information' => [
                'title'  => 'Información de dirección',

                'entries' => [
                    'street1'        => 'Calle 1',
                    'street2'        => 'Calle 2',
                    'city'           => 'Ciudad',
                    'zipcode'        => 'Código postal',
                    'country'        => 'País',
                    'currency-name'  => 'Nombre de la moneda',
                    'phone-code'     => 'Código telefónico',
                    'code'           => 'Nombre corto',
                    'country-name'   => 'Nombre del país',
                    'state-required' => 'Estado requerido',
                    'zip-required'   => 'Código postal requerido',
                    'create-country' => 'Crear país',
                    'state'          => 'Estado',
                    'state-name'     => 'Nombre del estado',
                    'state-code'     => 'Código del estado',
                    'create-state'   => 'Crear estado',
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
                    'company-foundation-date' => 'Fecha de fundación de la empresa',
                    'currency-create'         => 'Crear moneda',
                    'status'                  => 'Estado',
                ],
            ],

            'branding' => [
                'title'   => 'Identidad de marca',
                'entries' => [
                    'company-logo' => 'Logotipo de la empresa',
                    'color'        => 'Color',
                ],
            ],

            'contact-information' => [
                'title'   => 'Información de contacto',
                'entries' => [
                    'email'  => 'Correo electrónico',
                    'phone'  => 'Teléfono',
                    'mobile' => 'Teléfono',
                ],
            ],
        ],
    ],
];
