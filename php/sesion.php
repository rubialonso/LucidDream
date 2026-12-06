<?php
declare(strict_types=1);

// Sesión persistente por hasta siete días de inactividad.
require_once __DIR__ . '/config.php';

const LUCIDDREAM_SESSION_LIFETIME = 604800;

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', (string) LUCIDDREAM_SESSION_LIFETIME);
    session_name('luciddream_session');
    session_set_cookie_params([
        'lifetime' => LUCIDDREAM_SESSION_LIFETIME,
        'path' => '/',
        'secure' => luciddream_es_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!empty($_SESSION['usuario_id'])) {
    if (time() - (int) ($_SESSION['ultimo_acceso'] ?? time()) > LUCIDDREAM_SESSION_LIFETIME) {
        $_SESSION = [];
        session_regenerate_id(true);
    } else {
        $_SESSION['ultimo_acceso'] = time();
    }
}

if (empty($_SESSION['csrf_logout'])) {
    $_SESSION['csrf_logout'] = bin2hex(random_bytes(32));
}
