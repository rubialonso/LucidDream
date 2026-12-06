<?php
// Verificación del rol de administrador. El rol se consulta en la base de datos
// en cada petición, así que quitarlo tiene efecto inmediato.

function es_admin(mysqli $conexion, int $usuarioId): bool
{
    if ($usuarioId <= 0) {
        return false;
    }
    try {
        $stmt = $conexion->prepare('SELECT rol FROM usuarios WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return ($fila['rol'] ?? '') === 'admin';
    } catch (mysqli_sql_exception $e) {
        // Sin la migración database/migracion_admin.sql no existe la columna rol.
        return false;
    }
}

function requerir_admin(mysqli $conexion): void
{
    if (empty($_SESSION['usuario_id'])) {
        $conexion->close();
        header('Location: login.php');
        exit;
    }
    if (!es_admin($conexion, (int) $_SESSION['usuario_id'])) {
        $conexion->close();
        http_response_code(403);
        exit('No tienes permiso para ver esta página.');
    }
}
