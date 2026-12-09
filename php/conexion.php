<?php
// Las credenciales se guardan SOLO en php/config.local.php (ignorado por Git).
$configFile = __DIR__ . '/config.local.php';
if (!is_readable($configFile)) {
    error_log('LucidDream: falta la configuración local de base de datos.');
    http_response_code(500);
    exit('La base de datos no está configurada.');
}
$config = require $configFile;
$completa = is_array($config)
    && isset($config['host'], $config['user'], $config['password'], $config['database']);
if (!$completa) {
    error_log('LucidDream: configuración local de base de datos incompleta.');
    http_response_code(500);
    exit('La base de datos no está configurada correctamente.');
}
try {
    $conexion = new mysqli(
        $config['host'],
        $config['user'],
        $config['password'],
        $config['database']
    );
    $conexion->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('LucidDream: error al conectar a MariaDB: ' . $e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}
