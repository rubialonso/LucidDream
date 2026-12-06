<?php
require_once __DIR__ . '/php/sesion.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

$token = (string) ($_POST['csrf_email'] ?? '');
$esperado = (string) ($_SESSION['csrf_email'] ?? '');
if ($esperado === '' || !hash_equals($esperado, $token)) {
    http_response_code(403);
    exit('Solicitud no válida.');
}

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: login.php?email_estado=invalido');
    exit;
}

require_once __DIR__ . '/php/conexion.php';
$usuarioId = (int) $_SESSION['usuario_id'];
$estado = 'error';

try {
    $stmt = $conexion->prepare('UPDATE usuarios SET email = ? WHERE id = ?');
    $stmt->bind_param('si', $email, $usuarioId);
    $stmt->execute();
    $estado = 'guardado';
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $estado = (int) $e->getCode() === 1062 ? 'duplicado' : 'error';
} finally {
    $conexion->close();
}

header('Location: login.php?email_estado=' . $estado);
exit;
