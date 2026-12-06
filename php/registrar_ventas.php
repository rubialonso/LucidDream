<?php
declare(strict_types=1);

// Endpoint antiguo sin sesión, sin CSRF y sin validación de importes.
// Se deshabilita para evitar registros falsificados en la base de datos.
// Utiliza php/registrar_pedido.php para los pedidos simulados.
http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode([
    'ok' => false,
    'mensaje' => 'Este endpoint fue reemplazado por el registro de pedidos simulados.'
], JSON_UNESCAPED_UNICODE);
