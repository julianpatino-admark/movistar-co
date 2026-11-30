<?php

return [
    'enabled' => env('WHATSAPP_ENABLED', true),

    // Número de ventas con indicativo de país. Sin un número válido no se muestra el botón.
    'phone' => env('WHATSAPP_PHONE', '573234837159'),
    'message' => env('WHATSAPP_MESSAGE', 'Hola quiero información sobre sus productos'),
];
