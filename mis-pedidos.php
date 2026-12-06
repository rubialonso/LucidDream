<?php
require_once __DIR__ . '/php/sesion.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/php/conexion.php';
$usuarioId = (int) $_SESSION['usuario_id'];
$pedidos = [];
$errorPedidos = false;

try {
    // Solo los pedidos del usuario con sesión iniciada.
    $stmt = $conexion->prepare(
        'SELECT id, email, total, estado_correo, fecha
           FROM pedidos
          WHERE usuario_id = ?
          ORDER BY fecha DESC, id DESC'
    );
    $stmt->bind_param('i', $usuarioId);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($fila = $resultado->fetch_assoc()) {
        $fila['detalles'] = [];
        $pedidos[(int) $fila['id']] = $fila;
    }
    $stmt->close();

    if ($pedidos) {
        // Detalles de todos los pedidos del usuario en una sola consulta.
        $stmtDetalles = $conexion->prepare(
            'SELECT d.pedido_id, d.album, d.artista, d.cantidad, d.precio_unitario, d.subtotal, p.imagen
               FROM pedido_detalles d
               JOIN pedidos pe ON pe.id = d.pedido_id
               LEFT JOIN productos p ON p.id = d.id_producto
              WHERE pe.usuario_id = ?
              ORDER BY d.pedido_id DESC, d.id ASC'
        );
        $stmtDetalles->bind_param('i', $usuarioId);
        $stmtDetalles->execute();
        $resultadoDetalles = $stmtDetalles->get_result();
        while ($detalle = $resultadoDetalles->fetch_assoc()) {
            $idPedido = (int) $detalle['pedido_id'];
            if (isset($pedidos[$idPedido])) {
                $pedidos[$idPedido]['detalles'][] = $detalle;
            }
        }
        $stmtDetalles->close();
    }
} catch (mysqli_sql_exception $e) {
    error_log('LucidDream: error al consultar pedidos: ' . $e->getMessage());
    $errorPedidos = true;
    $pedidos = [];
} finally {
    $conexion->close();
}

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function moneda($valor): string
{
    return '$' . number_format((float) $valor, 2, '.', ',');
}

function portada($imagen): string
{
    if (!is_string($imagen) || !preg_match('~^img/albums/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~i', $imagen)) {
        return 'img/albums/sin-portada.svg';
    }
    return $imagen;
}

$estadosCorreo = [
    'enviado' => 'Correo enviado',
    'pendiente' => 'Correo pendiente',
    'fallido' => 'Correo no enviado',
];

$totalUnidades = 0;
$totalGastado = 0.0;
foreach ($pedidos as $pedido) {
    $totalGastado += (float) $pedido['total'];
    foreach ($pedido['detalles'] as $detalle) {
        $totalUnidades += (int) $detalle['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Mis pedidos</title>

    <!-- Links a Estilos -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/account.css?v=3">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

    <!-- =========================================
                    HEADER Y NAVBAR
    ========================================== -->

    <?php include 'includes/nav.php'; ?>

    <!-- =========================================
                    MIS PEDIDOS
    ========================================== -->

    <main>

        <section class="login account-page">

            <div class="wrapper account-dashboard">

                <div class="account-topbar">
                    <span class="account-eyebrow">LUCID DREAM / MI CUENTA / PEDIDOS</span>
                    <a href="login.php" class="account-back-link">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span>
                        Volver a mi cuenta
                    </a>
                </div>

                <div class="account-profile-heading">
                    <div class="account-avatar" aria-hidden="true">
                        <span class="material-symbols-rounded">receipt_long</span>
                    </div>
                    <div class="account-heading-text">
                        <p class="account-greeting">Historial de compras</p>
                        <h1>Mis <span>pedidos</span>.</h1>
                        <p class="account-subtitle">Consulta los pedidos simulados que has realizado. No se realizó ningún cobro real.</p>
                    </div>
                </div>

                <?php if ($errorPedidos): ?>
                    <p class="account-email-notice" role="alert">No fue posible cargar tus pedidos. Intenta nuevamente más tarde.</p>
                <?php elseif (!$pedidos): ?>
                    <section class="account-discover-card orders-empty">
                        <span class="material-symbols-rounded account-discover-icon" aria-hidden="true">shopping_bag</span>
                        <h2>Aún no tienes pedidos.</h2>
                        <p>Cuando confirmes un pedido desde el catálogo, aparecerá aquí con su detalle.</p>
                        <a href="productos.php" class="account-explore-link">
                            Ver catálogo
                            <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                        </a>
                    </section>
                <?php else: ?>
                    <div class="orders-summary" aria-label="Resumen de pedidos">
                        <div>
                            <span>Pedidos</span>
                            <strong><?= count($pedidos) ?></strong>
                        </div>
                        <div>
                            <span>Álbumes</span>
                            <strong><?= $totalUnidades ?></strong>
                        </div>
                        <div>
                            <span>Total acumulado</span>
                            <strong><?= e(moneda($totalGastado)) ?></strong>
                        </div>
                    </div>

                    <div class="orders-list">
                        <?php foreach ($pedidos as $idPedido => $pedido): ?>
                            <?php
                            $estado = (string) $pedido['estado_correo'];
                            $fecha = date('d/m/Y H:i', strtotime((string) $pedido['fecha']));
                            $unidades = array_sum(array_map(static fn($d) => (int) $d['cantidad'], $pedido['detalles']));
                            ?>
                            <details class="order-card">
                                <summary>
                                    <div class="order-main">
                                        <strong>Pedido #<?= (int) $idPedido ?></strong>
                                        <span><?= e($fecha) ?> · <?= $unidades ?> <?= $unidades === 1 ? 'álbum' : 'álbumes' ?></span>
                                    </div>
                                    <div class="order-side">
                                        <span class="order-status order-status-<?= e($estado) ?>">
                                            <?= e($estadosCorreo[$estado] ?? $estado) ?>
                                        </span>
                                        <strong class="order-total"><?= e(moneda($pedido['total'])) ?></strong>
                                        <span class="material-symbols-rounded order-chevron" aria-hidden="true">expand_more</span>
                                    </div>
                                </summary>

                                <ul class="order-items">
                                    <?php foreach ($pedido['detalles'] as $detalle): ?>
                                        <li>
                                            <img src="<?= e(portada($detalle['imagen'])) ?>"
                                                alt="Portada de <?= e((string) $detalle['album']) ?>"
                                                width="56" height="56" loading="lazy">
                                            <div class="order-item-info">
                                                <strong><?= e((string) $detalle['album']) ?></strong>
                                                <span><?= e((string) $detalle['artista']) ?></span>
                                            </div>
                                            <div class="order-item-price">
                                                <span><?= (int) $detalle['cantidad'] ?> × <?= e(moneda($detalle['precio_unitario'])) ?></span>
                                                <strong><?= e(moneda($detalle['subtotal'])) ?></strong>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <p class="order-email">Correo del pedido: <?= e((string) $pedido['email']) ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <!-- =========================================
                    FOOTER
    ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <script src="js/functions.js"></script>

</body>

</html>
