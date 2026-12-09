<?php
// Consulta de pedidos con sus detalles. $condicion debe ser SQL fijo escrito
// en el código (nunca datos del usuario); los valores van en $params.

function obtener_pedidos(
    mysqli $conexion,
    string $condicion = '1 = 1',
    string $tipos = '',
    array $params = [],
    int $limite = 200
): array {
    $limite = max(1, min($limite, 1000));
    $stmt = $conexion->prepare(
        "SELECT p.id, p.usuario_id, u.user AS usuario, p.email, p.total, p.estado_correo, p.fecha
           FROM pedidos p
           JOIN usuarios u ON u.id = p.usuario_id
          WHERE $condicion
          ORDER BY p.fecha DESC, p.id DESC
          LIMIT $limite"
    );
    if ($tipos !== '') {
        $stmt->bind_param($tipos, ...$params);
    }
    $stmt->execute();
    $pedidos = [];
    foreach ($stmt->get_result() as $fila) {
        $fila['detalles'] = [];
        $fila['unidades'] = 0;
        $pedidos[(int) $fila['id']] = $fila;
    }
    $stmt->close();

    if (!$pedidos) {
        return [];
    }

    $ids = array_keys($pedidos);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));
    $stmtDetalles = $conexion->prepare(
        "SELECT d.pedido_id, d.album, d.artista, d.cantidad, d.precio_unitario,
                d.subtotal, pr.imagen
           FROM pedido_detalles d
           LEFT JOIN productos pr ON pr.id = d.id_producto
          WHERE d.pedido_id IN ($marcadores)
          ORDER BY d.pedido_id DESC, d.id ASC"
    );
    $stmtDetalles->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmtDetalles->execute();
    foreach ($stmtDetalles->get_result() as $detalle) {
        $idPedido = (int) $detalle['pedido_id'];
        $pedidos[$idPedido]['detalles'][] = $detalle;
        $pedidos[$idPedido]['unidades'] += (int) $detalle['cantidad'];
    }
    $stmtDetalles->close();

    return $pedidos;
}
