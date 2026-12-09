<?php
require_once __DIR__ . '/php/sesion.php';

$recibido = (string) ($_POST['csrf_logout'] ?? '');
$esperado = (string) ($_SESSION['csrf_logout'] ?? '');

$valido = $_SERVER['REQUEST_METHOD'] === 'POST'
    && $esperado !== ''
    && hash_equals($esperado, $recibido);

if (!$valido) {
    http_response_code(403);
    exit('Solicitud no válida.');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
}
session_destroy();

header('Location: login.php?salio=1');
exit;
