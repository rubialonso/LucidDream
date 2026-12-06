<?php
// Credenciales: php/config.local.php en local (ignorado por Git) o
// variables de entorno en Railway. Ver php/config.php.
require_once __DIR__ . '/config.php';
$config = luciddream_config_bd();
if ($config === null) {
    error_log('LucidDream: falta la configuración de base de datos.');
    http_response_code(500);
    exit('La base de datos no está configurada.');
}
try {
    $conexion = new mysqli(
        $config['host'],
        $config['user'],
        $config['password'],
        $config['database'],
        $config['port']
    );
    $conexion->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('LucidDream: error al conectar a MariaDB: ' . $e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}
