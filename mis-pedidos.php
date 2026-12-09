<?php
require_once __DIR__ . '/php/sesion.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/php/conexion.php';
require_once __DIR__ . '/php/formato.php';
require_once __DIR__ . '/php/pedidos.php';
$usuarioId = (int) $_SESSION['usuario_id'];
$pedidos = [];
$errorPedidos = false;

try {
    // Solo los pedidos del usuario con sesión iniciada.
    $pedidos = obtener_pedidos($conexion, 'p.usuario_id = ?', 'i', [$usuarioId], 1000);
} catch (mysqli_sql_exception $e) {
    error_log('LucidDream: error al consultar pedidos: ' . $e->getMessage());
    $errorPedidos = true;
} finally {
    $conexion->close();
}

$totalUnidades = 0;
$totalGastado = 0.0;
foreach ($pedidos as $pedido) {
    $totalGastado += (float) $pedido['total'];
    $totalUnidades += $pedido['unidades'];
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

    <!-- ==========================================
         HEADER Y NAVBAR
         ========================================== -->

    <?php include 'includes/nav.php'; ?>

    <!-- ==========================================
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
                        <p class="account-subtitle">
                            Consulta los pedidos simulados que has realizado.
                            No se realizó ningún cobro real.
                        </p>
                    </div>
                </div>

                <?php if ($errorPedidos): ?>
                    <p class="account-email-notice" role="alert">
                        No fue posible cargar tus pedidos. Intenta nuevamente más tarde.
                    </p>
                <?php elseif (!$pedidos): ?>
                    <section class="account-discover-card orders-empty">
                        <span class="material-symbols-rounded account-discover-icon"
                            aria-hidden="true">shopping_bag</span>
                        <h2>Aún no tienes pedidos.</h2>
                        <p>
                            Cuando confirmes un pedido desde el catálogo,
                            aparecerá aquí con su detalle.
                        </p>
                        <a href="productos.php" class="account-explore-link">
                            Ver catálogo
                            <span class="material-symbols-rounded"
                                aria-hidden="true">arrow_forward</span>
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
                        <?php foreach ($pedidos as $pedido): ?>
                            <?php include 'includes/pedido-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <!-- ==========================================
         FOOTER
         ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <script src="js/functions.js"></script>

</body>

</html>
