<?php
// Archivo de conexión
include 'php/conexion.php';

// Recibir datos del carrito
$data = json_decode(file_get_contents('php://input'), true);

// Verificar que se recibieron datos
if (empty($data)) {
    die("No se recibieron datos");
}

foreach ($data as $venta) {
    $id_producto = $venta['id_producto'];
    $cantidad = $venta['cantidad'];
    $precio_unitario = $venta['precio_unitario'];

    // Insertar la venta en la base de datos
    $sql = "INSERT INTO ventas (id_producto, cantidad, precio_unitario) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        echo "Error en prepare: " . $conexion->error;
        continue;
    }

    $stmt->bind_param("iid", $id_producto, $cantidad, $precio_unitario);

    if ($stmt->execute() === TRUE) {
        echo "Venta registrada: ID Producto $id_producto, Cantidad $cantidad, Precio Unitario $precio_unitario\n";
    } else {
        echo "Error en execute: " . $stmt->error . "\n";
    }

    $stmt->close();
}

$conexion->close();
?>
