<?php
require_once __DIR__ . '/php/sesion.php';
if (empty($_SESSION['csrf_pedido'])) {
    $_SESSION['csrf_pedido'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Productos</title>
    <meta name="csrf-pedido" content="<?= htmlspecialchars((string) $_SESSION['csrf_pedido'], ENT_QUOTES, 'UTF-8') ?>">

    <!-- Links a Estilos -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/prod.css">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer">

</head>

<body>

     <!-- =========================================
                    HEADER Y NAVBAR
    ========================================== -->

    <?php include 'includes/nav.php'; ?>

    <!-- =========================================
                    CONTENIDO
    ========================================== -->

    <main>

        <!-- Banner -->

        <?php include 'includes/banner.php'; ?>
        <?php echo banner("banner-prod", "PRODUCTOS"); ?>

        <?php
        include 'php/conexion.php';
        $albumes = [];
        $resultado = $conexion->query("SELECT id, album, artista, precio, imagen FROM productos ORDER BY id");
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $albumes[] = $fila;
            }
        }
        $conexion->close();
        ?>

        <div id="mensaje-pedido" class="mensaje-pedido" role="status" aria-live="polite" hidden></div>
        <section class="contenedor">
            <div class="contenedor-items">
                <?php if (empty($albumes)): ?>
                    <p>No hay álbumes registrados todavía.</p>
                <?php else: ?>
                    <?php foreach ($albumes as $album): ?>
                        <?php
                        $titulo = htmlspecialchars($album['album'], ENT_QUOTES, 'UTF-8');
                        $artista = htmlspecialchars($album['artista'], ENT_QUOTES, 'UTF-8');
                        $imagen = $album['imagen'];
                        // Solo aceptar rutas relativas a la carpeta de portadas, no URLs arbitrarias.
                        if (!is_string($imagen) || !preg_match('~^img/albums/[a-zA-Z0-9_-]+\\.(jpg|jpeg|png|webp)$~i', $imagen)) {
                            $imagen = 'img/albums/sin-portada.svg';
                        }
                        $precioDisponible = $album['precio'] !== null;
                        ?>
                        <div class="item" data-producto-id="<?= (int)$album['id'] ?>">
                            <span class="titulo-item"><?= $titulo ?></span>
                            <img src="<?= htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Portada de <?= $titulo ?>" class="img-item" loading="lazy">
                            <span class="artista-item"><?= $artista ?></span>
                            <span class="precio-item">
                                <?= $precioDisponible ? '$' . number_format((float)$album['precio'], 2, '.', '') : 'Precio pendiente' ?>
                            </span>
                            <?php if ($precioDisponible): ?>
                                <button class="boton-item">Agregar al Carrito</button>
                            <?php else: ?>
                                <button disabled title="Precio pendiente">No disponible</button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- =========================================
                        CARRITO
            ========================================== -->

            <a href="#carrito" class="carrito-flotante" hidden>
                <i class='bx bx-cart'></i>
                <span>Ver carrito</span>
                <strong class="carrito-flotante-total">$0.00</strong>
            </a>

            <aside class="carrito" id="carrito">

                <div class="header-carrito">

                    <h2>Tu Carrito</h2>

                </div>

                <div class="carrito-items">

                </div>

                <div class="carrito-total">

                    <div class="fila">

                        <strong>Tu Total</strong>

                        <span class="carrito-precio-total">

                            $0.00

                        </span>

                    </div>

                    <button class="btn-pagar" type="button" disabled>

                        Confirmar Pedido
                        <i class="fa-solid fa-bag-shopping"></i>

                    </button>
                    <p class="carrito-aviso">Pedido de demostración: no se cobra dinero ni se envían productos.</p>

                </div>

            </aside>

        </section>

    </main>

    <!-- =========================================
            VENTANA DE PEDIDO CONFIRMADO
    ========================================== -->

    <div class="modal-pedido" id="modal-pedido" hidden>
        <div class="modal-pedido-fondo" data-cerrar-modal></div>
        <section class="modal-pedido-caja" role="dialog" aria-modal="true" aria-labelledby="modal-pedido-titulo">
            <button type="button" class="modal-pedido-cerrar" data-cerrar-modal aria-label="Cerrar">
                <i class='bx bx-x'></i>
            </button>
            <header class="modal-pedido-encabezado">
                <span class="modal-pedido-marca">LUCID DREAM</span>
                <span class="modal-pedido-sub">Confirmar Pedido</span>
            </header>
            <div class="modal-pedido-cuerpo">
                <div class="modal-pedido-check" aria-hidden="true"><i class='bx bx-check'></i></div>
                <h2 id="modal-pedido-titulo">¡Gracias por tu compra, <span data-campo="usuario"></span>!</h2>
                <p class="modal-pedido-agradecimiento">
                    Nos hace muy felices que formes parte de Lucid Dream.
                    Esperamos que estos álbumes acompañen muchos de tus momentos.
                </p>
                <p class="modal-pedido-numero">Tu pedido <strong>#<span data-campo="numero"></span></strong> fue registrado.</p>
                <p class="modal-pedido-correo">
                    <i class='bx bx-envelope'></i>
                    <span>Te enviamos una confirmación a <strong data-campo="email"></strong>.</span>
                </p>
                <p class="modal-pedido-aviso">
                    <strong>Esto es una simulación:</strong> no se realizó ningún cobro ni se enviará mercancía.
                </p>
                <div class="modal-pedido-tabla-wrap">
                    <table class="modal-pedido-tabla">
                        <thead>
                            <tr>
                                <th>Álbum</th>
                                <th>Cant.</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody data-campo="detalles"></tbody>
                    </table>
                </div>
                <p class="modal-pedido-total">Total: <strong data-campo="total"></strong></p>
                <div class="modal-pedido-acciones">
                    <button type="button" class="modal-pedido-boton" data-cerrar-modal>Seguir explorando</button>
                    <a href="mis-pedidos.php" class="modal-pedido-enlace">Ver mis pedidos</a>
                </div>
            </div>
        </section>
    </div>
    <!-- =========================================
                    FOOTER
    ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <!-- =========================================
                    SCRIPTS
    ========================================== -->

    <script src="js/functions.js"></script>
    <script src="js/carrito.js?v=3"></script>

</body>

</html>