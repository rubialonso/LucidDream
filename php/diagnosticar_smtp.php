<?php
declare(strict_types=1);

/**
 * Prueba la conexión y autenticación SMTP desde la terminal.
 * No envía correo, no crea pedidos y nunca imprime claves.
 *
 * Ejecutar desde la raíz del proyecto:
 *   php php/diagnosticar_smtp.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function fallarDiagnostico(string $mensaje, string $sugerencia): never
{
    fwrite(STDERR, "ERROR: $mensaje\n");
    fwrite(STDERR, "Siguiente paso: $sugerencia\n");
    exit(1);
}

$archivoConfig = __DIR__ . '/config.mail.local.php';
$autoload = dirname(__DIR__) . '/vendor/autoload.php';

if (!is_file($archivoConfig)) {
    fallarDiagnostico(
        'No existe php/config.mail.local.php.',
        'Copia php/config.mail.local.example.php y completa tu configuración privada.'
    );
}
if (!is_file($autoload)) {
    fallarDiagnostico(
        'No existe vendor/autoload.php.',
        'Ejecuta composer install en la raíz de LucidDream.'
    );
}
if (!extension_loaded('openssl')) {
    fallarDiagnostico(
        'La extensión PHP OpenSSL no está habilitada.',
        'Comprueba php -m y habilita openssl para conexiones TLS.'
    );
}

$config = require $archivoConfig;
if (!is_array($config)) {
    fallarDiagnostico('La configuración no devuelve un array.', 'Revisa php/config.mail.local.php.');
}
foreach (['host', 'username', 'password', 'from_email'] as $campo) {
    if (!isset($config[$campo]) || !is_string($config[$campo])
        || trim($config[$campo]) === '') {
        fallarDiagnostico("Falta el campo $campo.", 'Completa la configuración de Mailtrap.');
    }
}
if (!filter_var($config['from_email'], FILTER_VALIDATE_EMAIL)) {
    fallarDiagnostico(
        'El remitente from_email no tiene un formato válido.',
        'Usa un correo de prueba como remitente. No cambies las credenciales SMTP.'
    );
}

$host = trim($config['host']);
$puerto = (int) ($config['port'] ?? 587);
$cifrado = (string) ($config['encryption'] ?? 'tls');

if ($puerto < 1 || $puerto > 65535 || !in_array($cifrado, ['tls', 'ssl'], true)) {
    fallarDiagnostico(
        'Puerto o cifrado no admitido.',
        'Configura 2525 con tls para Mailtrap Sandbox, o 465 con ssl.'
    );
}

require_once $autoload;
if (!class_exists(\PHPMailer\PHPMailer\SMTP::class)) {
    fallarDiagnostico('PHPMailer no está cargado.', 'Comprueba composer show phpmailer/phpmailer.');
}

$smtp = new \PHPMailer\PHPMailer\SMTP();
$smtp->do_debug = \PHPMailer\PHPMailer\SMTP::DEBUG_OFF;
$smtp->Timeout = 12;

echo "Diagnóstico SMTP de LucidDream\n";
echo "Destino: " . $host . ':' . $puerto . " ($cifrado)\n";
echo "Las credenciales no se mostrarán y no se enviará ningún correo.\n\n";

try {
    $hostConexion = $cifrado === 'ssl' ? 'ssl://' . $host : $host;
    if (!$smtp->connect($hostConexion, $puerto, 12)) {
        fallarDiagnostico(
            'No se pudo conectar al servidor SMTP.',
            'Verifica host, puerto, red y firewall. Prueba otro puerto admitido por Mailtrap.'
        );
    }
    echo "[OK] Conexión TCP al servidor SMTP\n";

    $nombreLocal = gethostname() ?: 'localhost';
    if (!$smtp->hello($nombreLocal)) {
        fallarDiagnostico(
            'El servidor SMTP no aceptó EHLO.',
            'Comprueba que el host y el puerto corresponden a SMTP.'
        );
    }
    echo "[OK] Saludo SMTP\n";

    if ($cifrado === 'tls') {
        if (!$smtp->startTLS()) {
            fallarDiagnostico(
                'No se pudo establecer STARTTLS.',
                'Comprueba OpenSSL, certificados y el puerto indicado por Mailtrap.'
            );
        }
        if (!$smtp->hello($nombreLocal)) {
            fallarDiagnostico('EHLO tras STARTTLS falló.', 'Revisa el servidor SMTP.');
        }
        echo "[OK] Conexión cifrada con STARTTLS\n";
    } else {
        echo "[OK] Conexión cifrada SMTPS\n";
    }

    if (!$smtp->authenticate($config['username'], $config['password'])) {
        $error = $smtp->getError();
        $codigo = (string) ($error['smtp_code'] ?? '');
        $detalle = $codigo !== '' ? " (código SMTP $codigo)" : '';
        fallarDiagnostico(
            'Autenticación SMTP rechazada' . $detalle . '.',
            'Copia exactamente las credenciales SMTP de tu bandeja de Mailtrap Sandbox, no las de inicio de sesión de Mailtrap.'
        );
    }

    echo "[OK] Autenticación SMTP\n\n";
    echo "La conexión está configurada. Ya puedes probar un pedido simulado nuevo.\n";
} catch (\Throwable $error) {
    // El detalle original puede contener datos del servidor; no mostrar ni registrar secretos.
    fallarDiagnostico(
        'La prueba SMTP terminó con un error inesperado (' . get_class($error) . ').',
        'Comprueba conectividad, configuración y extensiones de PHP.'
    );
} finally {
    $smtp->quit();
    $smtp->close();
}
