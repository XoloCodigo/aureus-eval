<?php

return [
    'global-search' => [
        'email' => 'Correo electrónico',
        'phone' => 'Teléfono',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => 'General',

                'fields' => [
                    'company'    => 'Empresa',
                    'avatar'     => 'Avatar',
                    'tax-id'     => 'RFC',
                    'job-title'  => 'Puesto',
                    'phone'      => 'Teléfono',
                    'mobile'     => 'Celular',
                    'email'      => 'Correo electrónico',
                    'website'    => 'Sitio web',
                    'title'      => 'Título',
                    'name'       => 'Nombre',
                    'short-name' => 'Nombre corto',
                    'tags'       => 'Etiquetas',
                    'color'      => 'Color',
                ],

                'address' => [
                    'title' => 'Dirección',

                    'fields' => [
                        'street1'  => 'Calle 1',
                        'street2'  => 'Calle 2',
                        'city'     => 'Ciudad',
                        'zip'      => 'Código postal',
                        'state'    => 'Estado',
                        'country'  => 'País',
                        'name'     => 'Nombre',
                        'code'     => 'Nombre corto',
                    ],
                ],
            ],
        ],

        'tabs' => [
            'sales-purchase' => [
                'title' => 'Ventas y compras',

                'fields' => [
                    'responsible'           => 'Responsable',
                    'responsible-hint-text' => 'Este es el vendedor interno responsable de este cliente',
                    'company-id'            => 'ID de empresa',
                    'company-id-hint-text'  => 'El número de registro de la empresa, usado si es diferente del RFC. Debe ser único entre todos los contactos dentro del mismo país.',
                    'reference'             => 'Referencia',
                    'industry'              => 'Industria',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'parent'     => 'Padre',
        ],

        'groups' => [
            'account-type' => 'Tipo de cuenta',
            'parent'       => 'Padre',
            'title'        => 'Título',
            'job-title'    => 'Puesto',
            'industry'     => 'Industria',
        ],

        'filters' => [
            'account-type'     => 'Tipo de cuenta',
            'name'             => 'Nombre',
            'email'            => 'Correo electrónico',
            'parent'           => 'Padre',
            'title'            => 'Título',
            'tax-id'           => 'RFC',
            'phone'            => 'Teléfono',
            'mobile'           => 'Celular',
            'job-title'        => 'Puesto',
            'website'          => 'Sitio web',
            'company-registry' => 'Registro de empresa',
            'responsible'      => 'Responsable',
            'reference'        => 'Referencia',
            'parent'           => 'Padre',
            'creator'          => 'Creador',
            'company'          => 'Empresa',
            'industry'         => 'Industria',
            'industry'         => 'Industria',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => 'Contacto actualizado',
                    'body'  => 'El contacto ha sido actualizado correctamente.',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => 'Contacto restaurado',
                    'body'  => 'El contacto ha sido restaurado correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Contacto eliminado',
                    'body'  => 'El contacto ha sido eliminado correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => 'Contacto eliminado permanentemente',
                        'body'  => 'El contacto ha sido eliminado permanentemente.',
                    ],

                    'error' => [
                        'title' => 'No se pudo eliminar el contacto',
                        'body'  => 'El contacto no puede eliminarse porque está en uso actualmente.',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => 'Contactos restaurados',
                    'body'  => 'Los contactos han sido restaurados correctamente.',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => 'Contactos eliminados',
                    'body'  => 'Los contactos han sido eliminados correctamente.',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => 'Contactos eliminados permanentemente',
                        'body'  => 'Los contactos han sido eliminados permanentemente.',
                    ],

                    'error' => [
                        'title' => 'No se pudieron eliminar los contactos',
                        'body'  => 'Los contactos no pueden eliminarse porque están en uso actualmente.',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => 'General',

                'fields' => [
                    'company'    => 'Empresa',
                    'avatar'     => 'Avatar',
                    'tax-id'     => 'RFC',
                    'job-title'  => 'Puesto',
                    'phone'      => 'Teléfono',
                    'mobile'     => 'Celular',
                    'email'      => 'Correo electrónico',
                    'website'    => 'Sitio web',
                    'title'      => 'Título',
                    'name'       => 'Nombre',
                    'short-name' => 'Nombre corto',
                    'tags'       => 'Etiquetas',
                ],

                'address' => [
                    'title' => 'Dirección',

                    'fields' => [
                        'street1'  => 'Calle 1',
                        'street2'  => 'Calle 2',
                        'city'     => 'Ciudad',
                        'zip'      => 'Código postal',
                        'state'    => 'Estado',
                        'country'  => 'País',
                        'name'     => 'Nombre',
                        'code'     => 'Nombre corto',
                    ],
                ],
            ],
        ],

        'tabs' => [
            'sales-purchase' => [
                'title' => 'Ventas y compras',

                'fields' => [
                    'responsible'           => 'Responsable',
                    'responsible-hint-text' => 'Este es el vendedor interno responsable de este cliente',
                    'company-id'            => 'ID de empresa',
                    'company-id-hint-text'  => 'El número de registro de la empresa. Úselo si es diferente del RFC. Debe ser único entre todos los contactos de un mismo país',
                    'reference'             => 'Referencia',
                    'industry'              => 'Industria',
                ],
            ],
        ],
    ],
];
