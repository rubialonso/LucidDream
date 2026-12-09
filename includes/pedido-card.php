<?php
// Tarjeta desplegable de un pedido. Requiere php/formato.php.
// Variables: $pedido (de obtener_pedidos) y opcional $mostrarUsuario (bool).
$estadoPedido = (string) $pedido['estado_correo'];
$unidadesPedido = (int) $pedido['unidades'];
?>
<details class="order-card">
    <summary>
        <div class="order-main">
            <strong>Pedido #<?= (int) $pedido['id'] ?></strong>
            <span>
                <?php if (!empty($mostrarUsuario)): ?>
                    <a href="admin.php?seccion=usuarios&amp;id=<?= (int) $pedido['usuario_id'] ?>"
                        class="order-user-link"><?= e($pedido['usuario']) ?></a> ·
                <?php endif; ?>
                <?= e(fecha_corta($pedido['fecha'])) ?> ·
                <?= $unidadesPedido ?> <?= $unidadesPedido === 1 ? 'álbum' : 'álbumes' ?>
            </span>
        </div>
        <div class="order-side">
            <span class="order-status order-status-<?= e($estadoPedido) ?>">
                <?= e(ESTADOS_CORREO[$estadoPedido] ?? $estadoPedido) ?>
            </span>
            <strong class="order-total"><?= e(moneda($pedido['total'])) ?></strong>
            <span class="material-symbols-rounded order-chevron"
                aria-hidden="true">expand_more</span>
        </div>
    </summary>

    <ul class="order-items">
        <?php foreach ($pedido['detalles'] as $detalle): ?>
            <li>
                <img src="<?= e(portada($detalle['imagen'])) ?>"
                    alt="Portada de <?= e($detalle['album']) ?>"
                    width="56" height="56" loading="lazy">
                <div class="order-item-info">
                    <strong><?= e($detalle['album']) ?></strong>
                    <span><?= e($detalle['artista']) ?></span>
                </div>
                <div class="order-item-price">
                    <span>
                        <?= (int) $detalle['cantidad'] ?> ×
                        <?= e(moneda($detalle['precio_unitario'])) ?>
                    </span>
                    <strong><?= e(moneda($detalle['subtotal'])) ?></strong>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="order-email">Correo del pedido: <?= e($pedido['email']) ?></p>
</details>
