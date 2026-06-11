<?php

return [
    'manufacturing-manager' => [
        'unplan-order' => [
            'work-orders-already-done'    => "Algunas órdenes de trabajo ya están terminadas, por lo que no puede desplanificar esta orden de fabricación.\n\nSería una lástima desperdiciar todo ese avance, ¿verdad?",
            'work-orders-already-started' => "Algunas órdenes de trabajo ya han comenzado, por lo que no puede desplanificar esta orden de fabricación.\n\nSería una lástima desperdiciar todo ese avance, ¿verdad?",
        ],
    ],

    'work-center-productivity-log' => [
        'time-tracking'                    => 'Registro de tiempo: :name',
        'no-performance-productivity-loss' => "Necesita definir al menos una pérdida de productividad sin archivar en la categoría 'Rendimiento'. Créela desde los ajustes de configuración.",
    ],

    'work-center' => [
        'already-unblocked' => 'Ya ha sido desbloqueado.',
    ],

    'work-order' => [
        'unblock-work-center'        => 'Desbloquee el centro de trabajo para iniciar la orden de trabajo.',
        'already-done-or-cancelled'  => 'No puede iniciar una orden de trabajo que ya está terminada o cancelada',
        'no-calendar-on-work-center' => 'No hay un calendario definido en el centro de trabajo :name.',
        'no-productivity-loss'       => "Necesita definir al menos una pérdida de productividad en la categoría 'Productividad'. Créela desde los ajustes de configuración.",
        'no-performance-loss'        => "Necesita definir al menos una pérdida de productividad en la categoría 'Rendimiento'. Créela desde los ajustes de configuración.",
        'impossible-to-plan'         => 'No es posible planificar la orden de trabajo. Verifique la disponibilidad del centro de trabajo.',
    ],

    'order' => [
        'product-in-byproducts'                    => 'No puede tener :product como producto terminado y en los subproductos a la vez',
        'missing-lot-serial-number'                => 'Debe proporcionar el número de lote/serie de los productos y "consumirlos": :missing_products',
        'serial-number-already-produced'           => 'Este número de serie para el producto :product ya ha sido producido',
        'byproduct-serial-number-already-produced' => 'El número de serie :number usado para el subproducto :product ya ha sido producido',
        'component-serial-number-consumed'         => 'El número de serie :number usado para el componente :component ya ha sido consumido',
        'components-availability'                  => [
            'available'     => 'Disponible',
            'not-available' => 'No disponible',
            'expected'      => 'Esperado el :date',
        ],
    ],
];
