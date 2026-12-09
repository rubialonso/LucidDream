<?php
declare(strict_types=1);

require_once __DIR__ . '/sesion.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respuestaPedido(int $codigo, string $mensaje, array $extra = []): never
{
    http_response_code($codigo);
    echo json_encode(
        array_merge(['ok' => $codigo >= 200 && $codigo < 300, 'mensaje' => $mensaje], $extra),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

function dineroDesdeCentavos(int $centavos): string
{
    return intdiv($centavos, 100) . '.' . str_pad((string) ($centavos % 100), 2, '0', STR_PAD_LEFT);
}

function buscarPedidoPorClave(mysqli $db, string $clave): ?array
{
    $stmt = $db->prepare(
        'SELECT p.id, p.usuario_id, p.total, p.estado_correo, p.email, u.user AS usuario'
        . ' FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id'
        . ' WHERE p.clave_solicitud = ? LIMIT 1'
    );
    $stmt->bind_param('s', $clave);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $fila ?: null;
}

/** Líneas del pedido con los mismos datos que lleva el correo de confirmación. */
function detallesParaCliente(array $detalles): array
{
    return array_map(static fn (array $d): array => [
        'album' => (string) $d['album'],
        'artista' => (string) $d['artista'],
        'cantidad' => (int) $d['cantidad'],
        'precio_unitario' => (string) $d['precio_unitario'],
        'subtotal' => (string) $d['subtotal'],
    ], $detalles);
}

function respuestaExistente(mysqli $db, array $pedido, int $usuarioId): never
{
    if ((int) $pedido['usuario_id'] !== $usuarioId) {
        respuestaPedido(409, 'La solicitud no es válida.');
    }
    $pedidoId = (int) $pedido['id'];
    $stmt = $db->prepare(
        'SELECT album, artista, cantidad, precio_unitario, subtotal'
        . ' FROM pedido_detalles WHERE pedido_id = ? ORDER BY id'
    );
    $stmt->bind_param('i', $pedidoId);
    $stmt->execute();
    $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    respuestaPedido(200, 'El pedido ya estaba registrado; no se duplicó.', [
        'pedido_id' => $pedidoId,
        'total' => (string) $pedido['total'],
        'correo' => (string) $pedido['estado_correo'],
        'usuario' => (string) $pedido['usuario'],
        'email' => (string) $pedido['email'],
        'detalles' => detallesParaCliente($detalles),
        'repetido' => true,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respuestaPedido(405, 'Método no permitido.');
}

if (empty($_SESSION['usuario_id'])) {
    respuestaPedido(401, 'Inicia sesión antes de hacer un pedido simulado.');
}

$token = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
$esperado = (string) ($_SESSION['csrf_pedido'] ?? '');
if ($esperado === '' || !hash_equals($esperado, $token)) {
    respuestaPedido(403, 'Sesión de compra inválida. Actualiza la página.');
}

$raw = file_get_contents('php://input');
if (!is_string($raw) || strlen($raw) > 12000) {
    respuestaPedido(413, 'La solicitud es demasiado grande.');
}

try {
    $datos = json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
} catch (JsonException $error) {
    respuestaPedido(400, 'Datos de pedido incorrectos.');
}

$items = is_array($datos) ? ($datos['items'] ?? null) : null;
$clave = is_array($datos) ? ($datos['clave'] ?? null) : null;
if (!is_string($clave)
    || !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $clave)
    || !is_array($items) || !array_is_list($items) || count($items) < 1 || count($items) > 20) {
    respuestaPedido(422, 'Selecciona entre 1 y 20 álbumes para el pedido.');
}

$productosSolicitados = [];
$cantidadTotal = 0;
foreach ($items as $item) {
    if (!is_array($item) || !isset($item['id'], $item['cantidad'])
        || !is_int($item['id']) || !is_int($item['cantidad'])
        || $item['id'] < 1 || $item['cantidad'] < 1 || $item['cantidad'] > 25
        || isset($productosSolicitados[$item['id']])) {
        respuestaPedido(422, 'El carrito contiene productos o cantidades inválidas.');
    }
    $productosSolicitados[$item['id']] = $item['cantidad'];
    $cantidadTotal += $item['cantidad'];
}
if ($cantidadTotal > 100) {
    respuestaPedido(422, 'El pedido supera el máximo de 100 unidades.');
}

$idUsuario = (int) $_SESSION['usuario_id'];
$db = null;
$transaccion = false;
$pedidoId = null;
$detallePedido = [];
$nombreUsuario = '';
$emailUsuario = '';
$totalTexto = '';

try {
    require __DIR__ . '/conexion.php';
    $db = $conexion;

    $stmt = $db->prepare('SELECT user, email FROM usuarios WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$usuario) {
        respuestaPedido(401, 'Tu cuenta ya no está disponible. Vuelve a iniciar sesión.');
    }

    $nombreUsuario = (string) $usuario['user'];
    $emailUsuario = trim((string) ($usuario['email'] ?? ''));
    if (!filter_var($emailUsuario, FILTER_VALIDATE_EMAIL)) {
        respuestaPedido(422, 'Agrega un correo válido desde Mi cuenta antes de comprar.');
    }

    $existente = buscarPedidoPorClave($db, $clave);
    if ($existente !== null) {
        respuestaExistente($db, $existente, $idUsuario);
    }

    if (time() - (int) ($_SESSION['ultimo_pedido_at'] ?? 0) < 10) {
        respuestaPedido(429, 'Espera unos segundos antes de hacer otro pedido.');
    }

    $db->begin_transaction();
    $transaccion = true;

    $centavosTotal = 0;
    $stmtProducto = $db->prepare(
        'SELECT id, album, artista, precio FROM productos WHERE id = ? LIMIT 1'
    );
    foreach ($productosSolicitados as $idProducto => $cantidad) {
        $stmtProducto->bind_param('i', $idProducto);
        $stmtProducto->execute();
        $producto = $stmtProducto->get_result()->fetch_assoc();

        if (!$producto || $producto['precio'] === null) {
            $stmtProducto->close();
            $db->rollback();
            $transaccion = false;
            respuestaPedido(422, 'Uno de los álbumes no está disponible. Recarga el catálogo.');
        }

        // Calcular desde los DECIMAL de MariaDB, nunca desde los precios del navegador.
        $partes = explode('.', (string) $producto['precio'], 2);
        $centavos = ((int) $partes[0] * 100) + (int) str_pad($partes[1] ?? '', 2, '0');
        $subtotalCentavos = $centavos * $cantidad;
        $centavosTotal += $subtotalCentavos;

        if ($centavosTotal > 9999999999) {
            $stmtProducto->close();
            $db->rollback();
            $transaccion = false;
            respuestaPedido(422, 'El importe del pedido excede el máximo permitido.');
        }

        $detallePedido[] = [
            'id_producto' => $idProducto,
            'album' => (string) $producto['album'],
            'artista' => (string) $producto['artista'],
            'cantidad' => $cantidad,
            'precio_unitario' => dineroDesdeCentavos($centavos),
            'subtotal' => dineroDesdeCentavos($subtotalCentavos),
        ];
    }
    $stmtProducto->close();

    $totalTexto = dineroDesdeCentavos($centavosTotal);

    $stmtPedido = $db->prepare(
        'INSERT INTO pedidos (usuario_id, clave_solicitud, email, total) VALUES (?, ?, ?, ?)'
    );
    $stmtPedido->bind_param('isss', $idUsuario, $clave, $emailUsuario, $totalTexto);
    $stmtPedido->execute();
    $pedidoId = (int) $db->insert_id;
    $stmtPedido->close();

    $stmtLinea = $db->prepare(
        'INSERT INTO pedido_detalles'
        . ' (pedido_id, id_producto, album, artista, cantidad, precio_unitario, subtotal)'
        . ' VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($detallePedido as $detalle) {
        $idProducto = (int) $detalle['id_producto'];
        $album = $detalle['album'];
        $artista = $detalle['artista'];
        $cantidad = (int) $detalle['cantidad'];
        $precioUnitario = $detalle['precio_unitario'];
        $subtotal = $detalle['subtotal'];

        $stmtLinea->bind_param(
            'iississ',
            $pedidoId,
            $idProducto,
            $album,
            $artista,
            $cantidad,
            $precioUnitario,
            $subtotal
        );
        $stmtLinea->execute();
    }
    $stmtLinea->close();

    $db->commit();
    $transaccion = false;
    $_SESSION['ultimo_pedido_at'] = time();
} catch (Throwable $error) {
    if ($db instanceof mysqli && $transaccion) {
        $db->rollback();
    }

    // Si la solicitud llegó dos veces por latencia, recuperar el pedido original.
    if ($db instanceof mysqli && (int) $error->getCode() === 1062) {
        $existente = buscarPedidoPorClave($db, $clave);
        if ($existente !== null) {
            respuestaExistente($db, $existente, $idUsuario);
        }
    }

    error_log('LucidDream: no se pudo registrar un pedido simulado');
    respuestaPedido(500, 'No se pudo registrar el pedido. Intenta de nuevo.');
}

// El pedido ya quedó registrado. Un fallo SMTP no revierte la compra simulada.
$estadoCorreo = 'pendiente';
try {
    require_once __DIR__ . '/enviar_correo_pedido.php';
    $estadoCorreo = enviarCorreoPedido([
        'id' => $pedidoId,
        'usuario' => $nombreUsuario,
        'email' => $emailUsuario,
        'total' => $totalTexto,
    ], $detallePedido);
} catch (Throwable $error) {
    $estadoCorreo = 'fallido';
    error_log('LucidDream: error al preparar el correo del pedido #' . $pedidoId);
}

try {
    $stmt = $db->prepare('UPDATE pedidos SET estado_correo = ? WHERE id = ?');
    $stmt->bind_param('si', $estadoCorreo, $pedidoId);
    $stmt->execute();
    $stmt->close();
} catch (Throwable $error) {
    error_log('LucidDream: no se pudo actualizar el estado del correo #' . $pedidoId);
}
if ($db instanceof mysqli) {
    $db->close();
}

respuestaPedido(201, 'Pedido simulado registrado correctamente.', [
    'pedido_id' => $pedidoId,
    'total' => $totalTexto,
    'correo' => $estadoCorreo,
    'usuario' => $nombreUsuario,
    'email' => $emailUsuario,
    'detalles' => detallesParaCliente($detallePedido),
    'repetido' => false,
]);
