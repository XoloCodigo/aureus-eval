<?php

return [
    'global-search' => [
        'vendor'    => 'Proveedor',
        'reference' => 'Referencia',
        'amount'    => 'Importe',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => 'General',

                'fields' => [
                    'vendor'                   => 'Proveedor',
                    'vendor-reference'         => 'Referencia del proveedor',
                    'vendor-reference-tooltip' => 'El número de referencia de la orden de venta o cotización proporcionada por el proveedor. Se utiliza para la conciliación al recibir los productos, ya que esta referencia suele incluirse en la orden de entrega del proveedor.',
                    'agreement'                => 'Acuerdo',
                    'currency'                 => 'Moneda',
                    'confirmation-date'        => 'Fecha de confirmación',
                    'order-deadline'           => 'Fecha límite de la orden',
                    'expected-arrival'         => 'Llegada esperada',
                    'confirmed-by-vendor'      => 'Confirmado por el proveedor',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => 'Productos',

                'repeater' => [
                    'products' => [
                        'title'            => 'Productos',
                        'add-product-line' => 'Agregar producto',

                        'fields' => [
                            'product'             => 'Producto',
                            'expected-arrival'    => 'Llegada esperada',
                            'quantity'            => 'Cantidad',
                            'received'            => 'Recibido',
                            'billed'              => 'Facturado',
                            'unit'                => 'Unidad',
                            'packaging-qty'       => 'Cantidad de empaque',
                            'packaging'           => 'Empaque',
                            'taxes'               => 'Impuestos',
                            'discount-percentage' => 'Descuento (%)',
                            'unit-price'          => 'Precio unitario',
                            'amount'              => 'Importe',
                        ],

                        'notifications' => [
                            'quantity-below-received' => [
                                'title' => 'No se puede reducir la cantidad',
                                'body'  => 'No puede reducir la cantidad por debajo de la cantidad recibida (:qty).',
                            ],

                            'blanket-order-qty-limit' => [
                                'title' => 'La cantidad excede el límite del acuerdo de compra',
                                'body'  => 'La cantidad del producto (:product_qty) excede la cantidad disponible (:available_qty) del acuerdo de compra.',
                            ],
                        ],

                        'columns' => [
                            'product'             => 'Producto',
                            'expected-arrival'    => 'Llegada esperada',
                            'quantity'            => 'Cantidad',
                            'received'            => 'Recibido',
                            'billed'              => 'Facturado',
                            'unit'                => 'Unidad',
                            'packaging-qty'       => 'Cantidad de empaque',
                            'packaging'           => 'Empaque',
                            'taxes'               => 'Impuestos',
                            'discount-percentage' => 'Descuento (%)',
                            'unit-price'          => 'Precio unitario',
                            'amount'              => 'Importe',
                        ],

                        'delete-action' => [
                            'error' => [
                                'title' => 'No se puede eliminar el producto',
                                'body'  => 'Los productos no pueden eliminarse de una orden de compra confirmada.',
                            ],
                        ],
                    ],

                    'section' => [
                        'title' => 'Agregar sección',

                        'fields' => [],
                    ],

                    'note' => [
                        'title' => 'Agregar nota',

                        'fields' => [],
                    ],
                ],
            ],

            'additional' => [
                'title' => 'Información adicional',

                'fields' => [
                    'buyer'             => 'Comprador',
                    'company'           => 'Empresa',
                    'source-document'   => 'Documento de origen',
                    'incoterm'          => 'Incoterm',
                    'incoterm-tooltip'  => 'Los Términos Comerciales Internacionales (Incoterms) son un conjunto de términos comerciales estandarizados que se utilizan en las transacciones globales para definir las responsabilidades entre compradores y vendedores.',
                    'incoterm-location' => 'Ubicación del Incoterm',
                    'payment-term'      => 'Condiciones de pago',
                    'fiscal-position'   => 'Posición fiscal',
                ],
            ],

            'terms' => [
                'title' => 'Términos y condiciones',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'favorite'         => 'Favorito',
            'priority'         => 'Prioridad',
            'vendor-reference' => 'Referencia del proveedor',
            'reference'        => 'Referencia',
            'vendor'           => 'Proveedor',
            'buyer'            => 'Comprador',
            'company'          => 'Empresa',
            'order-deadline'   => 'Fecha límite de la orden',
            'source-document'  => 'Documento de origen',
            'untaxed-amount'   => 'Importe sin impuestos',
            'total-amount'     => 'Importe total',
            'status'           => 'Estado',
            'billing-status'   => 'Estado de facturación',
            'currency'         => 'Moneda',
        ],

        'groups' => [
            'vendor'     => 'Proveedor',
            'buyer'      => 'Comprador',
            'state'      => 'Estado',
            'created-at' => 'Creado el',
            'updated-at' => 'Actualizado el',
        ],

        'filters' => [
            'status'           => 'Estado',
            'vendor-reference' => 'Referencia del proveedor',
            'reference'        => 'Referencia',
            'untaxed-amount'   => 'Importe sin impuestos',
            'total-amount'     => 'Importe total',
            'order-deadline'   => 'Fecha límite de la orden',
            'vendor'           => 'Proveedor',
            'buyer'            => 'Comprador',
            'company'          => 'Empresa',
            'payment-term'     => 'Condiciones de pago',
            'incoterm'         => 'Incoterm',
            'status'           => 'Estado',
            'created-at'       => 'Creado el',
            'updated-at'       => 'Actualizado el',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => 'Orden eliminada',
                        'body'  => 'La orden ha sido eliminada correctamente.',
                    ],

                    'error' => [
                        'title' => 'No se pudo eliminar la orden',
                        'body'  => 'La orden no puede eliminarse porque está en uso actualmente.',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => 'Órdenes eliminadas',
                        'body'  => 'Las órdenes han sido eliminadas correctamente.',
                    ],

                    'error' => [
                        'title' => 'No se pudieron eliminar las órdenes',
                        'body'  => 'Las órdenes no pueden eliminarse porque están en uso actualmente.',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => 'General',

                'entries' => [
                    'purchase-order'           => 'Orden de compra',
                    'vendor'                   => 'Proveedor',
                    'vendor-reference'         => 'Referencia del proveedor',
                    'vendor-reference-tooltip' => 'El número de referencia de la orden de venta o cotización proporcionada por el proveedor. Se utiliza para la conciliación al recibir los productos, ya que esta referencia suele incluirse en la orden de entrega del proveedor.',
                    'agreement'                => 'Acuerdo',
                    'currency'                 => 'Moneda',
                    'confirmation-date'        => 'Fecha de confirmación',
                    'order-deadline'           => 'Fecha límite de la orden',
                    'expected-arrival'         => 'Llegada esperada',
                    'confirmed-by-vendor'      => 'Confirmado por el proveedor',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => 'Productos',

                'repeater' => [
                    'products' => [
                        'title'            => 'Productos',
                        'add-product-line' => 'Agregar producto',

                        'entries' => [
                            'product'             => 'Producto',
                            'expected-arrival'    => 'Llegada esperada',
                            'quantity'            => 'Cantidad',
                            'received'            => 'Recibido',
                            'billed'              => 'Facturado',
                            'unit'                => 'Unidad',
                            'packaging-qty'       => 'Cantidad de empaque',
                            'packaging'           => 'Empaque',
                            'taxes'               => 'Impuestos',
                            'discount-percentage' => 'Descuento (%)',
                            'unit-price'          => 'Precio unitario',
                            'amount'              => 'Importe',
                        ],
                    ],

                    'section' => [
                        'title' => 'Agregar sección',
                    ],

                    'note' => [
                        'title' => 'Agregar nota',
                    ],
                ],
            ],

            'additional' => [
                'title' => 'Información adicional',

                'entries' => [
                    'buyer'             => 'Comprador',
                    'company'           => 'Empresa',
                    'source-document'   => 'Documento de origen',
                    'incoterm'          => 'Incoterm',
                    'incoterm-tooltip'  => 'Los Términos Comerciales Internacionales (Incoterms) son un conjunto de términos comerciales estandarizados que se utilizan en las transacciones globales para definir las responsabilidades entre compradores y vendedores.',
                    'incoterm-location' => 'Ubicación del Incoterm',
                    'payment-term'      => 'Condiciones de pago',
                    'fiscal-position'   => 'Posición fiscal',
                ],
            ],

            'terms' => [
                'title' => 'Términos y condiciones',
            ],
        ],
    ],
];
