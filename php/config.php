<?php
declare(strict_types=1);

/**
 * Configuración de LucidDream.
 *
 * En local se leen los archivos privados php/config.local.php y
 * php/config.mail.local.php (ignorados por Git). Si no existen, como en
 * Railway, se usan variables de entorno.
 */

function luciddream_env(string ...$nombres): ?string
{
    foreach ($nombres as $nombre) {
        $valor = getenv($nombre);
        if ($valor !== false && $valor !== '') {
            return $valor;
        }
    }
    return null;
}

/** @return array{host:string,user:string,password:string,database:string,port:int}|null */
function luciddream_config_bd(): ?array
{
    $archivo = __DIR__ . '/config.local.php';
    if (is_readable($archivo)) {
        $config = require $archivo;
        if (!is_array($config)) {
            return null;
        }
    } else {
        // Railway (servicio MySQL) define MYSQLHOST, MYSQLPORT, MYSQLUSER,
        // MYSQLPASSWORD y MYSQLDATABASE; también se aceptan DB_*.
        $config = [
            'host' => luciddream_env('DB_HOST', 'MYSQLHOST'),
            'port' => luciddream_env('DB_PORT', 'MYSQLPORT'),
            'user' => luciddream_env('DB_USER', 'MYSQLUSER'),
            'password' => luciddream_env('DB_PASSWORD', 'MYSQLPASSWORD'),
            'database' => luciddream_env('DB_NAME', 'MYSQLDATABASE'),
        ];
    }

    foreach (['host', 'user', 'password', 'database'] as $campo) {
        if (!isset($config[$campo]) || !is_string($config[$campo])) {
            return null;
        }
    }
    $config['port'] = (int) ($config['port'] ?? 3306) ?: 3306;
    return $config;
}

/** @return array<string,mixed>|null */
function luciddream_config_correo(): ?array
{
    $archivo = __DIR__ . '/config.mail.local.php';
    if (is_file($archivo)) {
        $config = require $archivo;
        return is_array($config) ? $config : null;
    }

    $host = luciddream_env('SMTP_HOST');
    if ($host === null) {
        return null;
    }
    return [
        'host' => $host,
        'port' => (int) (luciddream_env('SMTP_PORT') ?? 587),
        'encryption' => luciddream_env('SMTP_ENCRYPTION') ?? 'tls',
        'username' => luciddream_env('SMTP_USERNAME') ?? '',
        'password' => luciddream_env('SMTP_PASSWORD') ?? '',
        'from_email' => luciddream_env('SMTP_FROM_EMAIL') ?? '',
        'from_name' => luciddream_env('SMTP_FROM_NAME') ?? 'LucidDream',
    ];
}

/** Railway termina HTTPS en su proxy y reenvía la petición por HTTP. */
function luciddream_es_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return luciddream_env('RAILWAY_ENVIRONMENT') !== null
        && strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}
