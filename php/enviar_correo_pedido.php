<?php
declare(strict_types=1);

/**
 * Envía el recibo de un pedido DEMOSTRATIVO.
 * Devuelve 'enviado', 'fallido' o 'pendiente' (falta configurar SMTP/Composer).
 * Nunca procesa pagos.
 */
function enviarCorreoPedido(array $pedido, array $detalles): string
{
    $configPath = __DIR__ . '/config.mail.local.php';
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';

    if (!is_file($configPath) || !is_file($autoload)) {
        return 'pendiente';
    }

    $config = require $configPath;
    if (!is_array($config)) {
        return 'pendiente';
    }

    foreach (['host', 'username', 'password', 'from_email'] as $campo) {
        if (empty($config[$campo]) || !is_string($config[$campo])) {
            return 'pendiente';
        }
    }

    if (!filter_var($config['from_email'], FILTER_VALIDATE_EMAIL)
        || !filter_var($pedido['email'], FILTER_VALIDATE_EMAIL)) {
        return 'fallido';
    }

    require_once $autoload;

    $esc = static fn (string $text): string =>
        htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $importe = static fn (string $num): string =>
        '$' . number_format((float) $num, 2, '.', ',') . ' MXN';

    $filas = '';
    $lineasTexto = [];
    foreach ($detalles as $detalle) {
        $nombre = $esc((string) $detalle['album']);
        $artista = $esc((string) $detalle['artista']);
        $cantidad = (int) $detalle['cantidad'];
        $precioUnitario = $importe((string) $detalle['precio_unitario']);
        $subtotal = $importe((string) $detalle['subtotal']);

        $filas .= '<tr><td style="padding:12px 8px;border-bottom:1px solid #dedde3;">'
            . '<strong>' . $nombre . '</strong><br><span style="color:#666;">' . $artista . '</span></td>'
            . '<td style="padding:12px 8px;border-bottom:1px solid #dedde3;text-align:center;">' . $cantidad . '</td>'
            . '<td style="padding:12px 8px;border-bottom:1px solid #dedde3;text-align:right;white-space:nowrap;">'
            . $precioUnitario . '</td>'
            . '<td style="padding:12px 8px;border-bottom:1px solid #dedde3;text-align:right;white-space:nowrap;">'
            . $subtotal . '</td></tr>';

        $lineasTexto[] = (string) $detalle['album'] . ' — ' . (string) $detalle['artista']
            . ' x' . $cantidad . ' a ' . $precioUnitario . ': ' . $subtotal;
    }

    $numero = (int) $pedido['id'];
    $usuario = $esc((string) $pedido['usuario']);
    $total = $importe((string) $pedido['total']);
    $html = '<!doctype html><html lang="es"><head><meta charset="utf-8"></head>'
        . '<body style="margin:0;padding:28px 14px;background:#f1eff4;font-family:Arial,sans-serif;color:#202026;">'
        . '<div style="max-width:620px;margin:auto;background:white;border-radius:14px;overflow:hidden;">'
        . '<div style="background:#16121c;color:white;padding:32px;text-align:center;">'
        . '<div style="font-size:29px;letter-spacing:3px;">LUCID DREAM</div>'
        . '<p style="margin:10px 0 0;color:#d7c5e9;">CONFIRMACIÓN DE PEDIDO SIMULADO</p></div>'
        . '<div style="padding:28px 25px;">'
        . '<h1 style="font-size:22px;">Gracias por tu pedido, ' . $usuario . '</h1>'
        . '<p>Tu pedido de demostración <strong>#' . $numero . '</strong> fue registrado.</p>'
        . '<p style="padding:13px;background:#fff4db;border-radius:8px;">'
        . '<strong>Esto es una simulación:</strong> no se realizó ningún cobro ni se enviará mercancía.</p>'
        . '<table style="width:100%;border-collapse:collapse;font-size:14px;">'
        . '<thead><tr><th style="text-align:left;padding:10px 8px;">Álbum</th>'
        . '<th>Cant.</th><th style="text-align:right;">Precio</th><th style="text-align:right;">Subtotal</th></tr></thead>'
        . '<tbody>' . $filas . '</tbody></table>'
        . '<p style="text-align:right;font-size:19px;font-weight:bold;">Total: ' . $total . '</p>'
        . '<p style="color:#777;font-size:13px;">Gracias por explorar LucidDream.</p></div></div></body></html>';

    $texto = "LUCID DREAM — PEDIDO SIMULADO\n\n"
        . 'Hola, ' . (string) $pedido['usuario'] . "\n"
        . 'Pedido #' . $numero . "\n\n"
        . implode("\n", $lineasTexto) . "\n\n"
        . 'Total: ' . $total . "\n\n"
        . "Compra de demostración. No se realizó ningún cobro ni envío real.\n";

    try {
        $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host = $config['host'];
        $mailer->Port = (int) ($config['port'] ?? 587);
        $mailer->SMTPAuth = true;
        $mailer->Username = $config['username'];
        $mailer->Password = $config['password'];
        $mailer->SMTPSecure = ($config['encryption'] ?? 'tls') === 'ssl'
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
            : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Timeout = 12;
        $mailer->CharSet = 'UTF-8';

        $mailer->setFrom($config['from_email'], (string) ($config['from_name'] ?? 'LucidDream'));
        $mailer->addAddress((string) $pedido['email'], (string) $pedido['usuario']);
        $mailer->isHTML(true);
        $mailer->Subject = 'LucidDream | Confirmación de pedido simulado #' . $numero;
        $mailer->Body = $html;
        $mailer->AltBody = $texto;
        $mailer->send();

        return 'enviado';
    } catch (\Throwable $error) {
        // Evitar exponer datos o claves del servidor SMTP al navegador.
        error_log('LucidDream: error al enviar confirmación del pedido #' . $numero);
        return 'fallido';
    }
}
