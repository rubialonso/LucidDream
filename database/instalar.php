<?php
declare(strict_types=1);

/**
 * Crea las tablas y carga el catálogo en la base configurada.
 * Se ejecuta al arrancar el contenedor en Railway y es seguro repetirlo:
 *  - lucid_dream.sql usa CREATE TABLE IF NOT EXISTS.
 *  - catalogo_27.sql solo se carga si la tabla productos está vacía.
 *
 * Uso: php database/instalar.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/php/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$config = luciddream_config_bd();
if ($config === null) {
    fwrite(STDERR, "instalar: no hay configuración de base de datos; se omite.\n");
    exit(0);
}

// La base de datos puede tardar unos segundos en aceptar conexiones.
$conexion = null;
for ($intento = 1; $intento <= 10; $intento++) {
    try {
        $conexion = new mysqli($config['host'], $config['user'], $config['password'],
            $config['database'], $config['port']);
        break;
    } catch (mysqli_sql_exception $e) {
        fwrite(STDERR, "instalar: esperando la base de datos ($intento/10)...\n");
        sleep(3);
    }
}
if ($conexion === null) {
    fwrite(STDERR, "instalar: no se pudo conectar; la app arrancará sin instalar el esquema.\n");
    exit(1);
}
$conexion->set_charset('utf8mb4');

/** Ejecuta un archivo .sql sobre la base ya seleccionada (ignora CREATE DATABASE / USE). */
function ejecutarSql(mysqli $conexion, string $archivo): void
{
    $sql = (string) file_get_contents($archivo);
    $sql = preg_replace('/^\s*CREATE DATABASE\b[^;]*;/mi', '', $sql);
    $sql = preg_replace('/^\s*USE\s+\S+\s*;/mi', '', $sql);
    $conexion->multi_query($sql);
    do {
        if ($resultado = $conexion->store_result()) {
            $resultado->free();
        }
    } while ($conexion->more_results() && $conexion->next_result());
}

ejecutarSql($conexion, __DIR__ . '/lucid_dream.sql');
echo "instalar: esquema listo.\n";

$productos = (int) $conexion->query('SELECT COUNT(*) FROM productos')->fetch_row()[0];
if ($productos === 0) {
    ejecutarSql($conexion, __DIR__ . '/catalogo_27.sql');
    echo "instalar: catálogo de 27 álbumes cargado.\n";
}

// Opcional: nombra administrador a la cuenta con este correo (variable ADMIN_EMAIL).
$adminEmail = luciddream_env('ADMIN_EMAIL');
if ($adminEmail !== null) {
    $stmt = $conexion->prepare("UPDATE usuarios SET rol = 'admin' WHERE email = ?");
    $stmt->bind_param('s', $adminEmail);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo "instalar: rol admin asignado.\n";
    }
}
