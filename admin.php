<?php
require_once __DIR__ . '/php/sesion.php';
require_once __DIR__ . '/php/conexion.php';
require_once __DIR__ . '/php/admin.php';
require_once __DIR__ . '/php/formato.php';
require_once __DIR__ . '/php/pedidos.php';

requerir_admin($conexion);

/* ---------- Parámetros (siempre contra listas blancas) ---------- */

$secciones = [
    'resumen' => ['Resumen', 'dashboard'],
    'usuarios' => ['Usuarios', 'group'],
    'pedidos' => ['Ventas', 'receipt_long'],
    'albumes' => ['Top álbumes', 'trophy'],
];
$seccion = (string) ($_GET['seccion'] ?? 'resumen');
if (!isset($secciones[$seccion])) {
    $seccion = 'resumen';
}

// SQL fijo por periodo; nunca se concatena texto enviado por el usuario.
$periodos = [
    'hoy' => ['Hoy', 'p.fecha >= CURDATE()'],
    '7d' => ['7 días', 'p.fecha >= CURDATE() - INTERVAL 6 DAY'],
    '30d' => ['30 días', 'p.fecha >= CURDATE() - INTERVAL 29 DAY'],
    'todo' => ['Todo', '1 = 1'],
];
$periodo = (string) ($_GET['periodo'] ?? 'todo');
if (!isset($periodos[$periodo])) {
    $periodo = 'todo';
}
$condicionPeriodo = $periodos[$periodo][1];

$estadoFiltro = (string) ($_GET['estado'] ?? '');
if (!isset(ESTADOS_CORREO[$estadoFiltro])) {
    $estadoFiltro = '';
}

$orden = ($_GET['orden'] ?? '') === 'ingresos' ? 'ingresos' : 'unidades';
$busqueda = trim(mb_substr((string) ($_GET['q'] ?? ''), 0, 100));
$usuarioDetalleId = max(0, (int) ($_GET['id'] ?? 0));

function url_admin(array $cambios = []): string
{
    $claves = ['seccion', 'periodo', 'estado', 'orden', 'q'];
    $base = array_intersect_key($_GET, array_flip($claves));
    $parametros = array_filter(
        array_merge($base, $cambios),
        static fn($v) => $v !== null && $v !== ''
    );
    return 'admin.php' . ($parametros ? '?' . http_build_query($parametros) : '');
}

// Clase extra para la pestaña o el filtro seleccionado.
function activo(bool $seleccionado): string
{
    return $seleccionado ? ' is-active' : '';
}

function top_albumes(mysqli $conexion, string $condicionPeriodo, string $orden, int $limite): array
{
    $ordenSql = $orden === 'ingresos'
        ? 'ingresos DESC, unidades DESC'
        : 'unidades DESC, ingresos DESC';
    $sql = "SELECT pr.id, pr.album, pr.artista, pr.imagen,
                   COALESCE(v.unidades, 0) AS unidades,
                   COALESCE(v.ingresos, 0) AS ingresos,
                   COALESCE(v.pedidos, 0) AS pedidos
              FROM productos pr
              LEFT JOIN (
                    SELECT d.id_producto,
                           SUM(d.cantidad) AS unidades,
                           SUM(d.subtotal) AS ingresos,
                           COUNT(DISTINCT d.pedido_id) AS pedidos
                      FROM pedido_detalles d
                      JOIN pedidos p ON p.id = d.pedido_id
                     WHERE $condicionPeriodo
                     GROUP BY d.id_producto
              ) v ON v.id_producto = pr.id
             ORDER BY $ordenSql, pr.album ASC";
    if ($limite > 0) {
        $sql .= ' LIMIT ' . $limite;
    }
    return $conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
}

/* ---------- Datos por sección ---------- */

$error = false;
$datos = [];

try {
    if ($seccion === 'resumen') {
        $datos['kpi'] = $conexion->query(
            "SELECT COUNT(*) AS pedidos,
                    COALESCE(SUM(p.total), 0) AS total,
                    COUNT(DISTINCT p.usuario_id) AS compradores
               FROM pedidos p
              WHERE $condicionPeriodo"
        )->fetch_assoc();
        $datos['unidades'] = (int) $conexion->query(
            "SELECT COALESCE(SUM(d.cantidad), 0)
               FROM pedido_detalles d
               JOIN pedidos p ON p.id = d.pedido_id
              WHERE $condicionPeriodo"
        )->fetch_row()[0];
        $datos['usuarios'] = (int) $conexion->query('SELECT COUNT(*) FROM usuarios')
            ->fetch_row()[0];
        $datos['fallidos'] = (int) $conexion->query(
            "SELECT COUNT(*) FROM pedidos p
              WHERE p.estado_correo <> 'enviado' AND $condicionPeriodo"
        )->fetch_row()[0];

        // Ventas por día de los últimos 14 días (independiente del filtro).
        $porDia = [];
        $resultado = $conexion->query(
            "SELECT DATE(fecha) AS dia, SUM(total) AS total, COUNT(*) AS pedidos
               FROM pedidos
              WHERE fecha >= CURDATE() - INTERVAL 13 DAY
              GROUP BY DATE(fecha)"
        );
        foreach ($resultado as $fila) {
            $porDia[$fila['dia']] = $fila;
        }
        $datos['grafica'] = [];
        for ($i = 13; $i >= 0; $i--) {
            $dia = date('Y-m-d', strtotime("-$i day"));
            $datos['grafica'][] = [
                'dia' => $dia,
                'total' => (float) ($porDia[$dia]['total'] ?? 0),
                'pedidos' => (int) ($porDia[$dia]['pedidos'] ?? 0),
            ];
        }

        $datos['recientes'] = obtener_pedidos($conexion, $condicionPeriodo, '', [], 5);
        $datos['top'] = array_values(array_filter(
            top_albumes($conexion, $condicionPeriodo, 'unidades', 5),
            static fn($a) => (int) $a['unidades'] > 0
        ));
    } elseif ($seccion === 'usuarios' && $usuarioDetalleId > 0) {
        $stmt = $conexion->prepare(
            'SELECT u.id, u.user, u.email, u.rol,
                    COUNT(p.id) AS pedidos, COALESCE(SUM(p.total), 0) AS gastado
               FROM usuarios u
               LEFT JOIN pedidos p ON p.usuario_id = u.id
              WHERE u.id = ?
              GROUP BY u.id'
        );
        $stmt->bind_param('i', $usuarioDetalleId);
        $stmt->execute();
        $datos['usuario'] = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $datos['pedidos'] = $datos['usuario']
            ? obtener_pedidos($conexion, 'p.usuario_id = ?', 'i', [$usuarioDetalleId], 1000)
            : [];
    } elseif ($seccion === 'usuarios') {
        $patron = '%' . addcslashes($busqueda, '%_\\') . '%';
        $stmt = $conexion->prepare(
            "SELECT u.id, u.user, u.email, u.rol,
                    COUNT(p.id) AS pedidos,
                    COALESCE(SUM(p.total), 0) AS gastado,
                    MAX(p.fecha) AS ultimo
               FROM usuarios u
               LEFT JOIN pedidos p ON p.usuario_id = u.id
              WHERE (? = '' OR u.user LIKE ? OR u.email LIKE ?)
              GROUP BY u.id
              ORDER BY gastado DESC, u.user ASC
              LIMIT 500"
        );
        $stmt->bind_param('sss', $busqueda, $patron, $patron);
        $stmt->execute();
        $datos['usuarios'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } elseif ($seccion === 'pedidos') {
        $condicion = $condicionPeriodo;
        $tipos = '';
        $params = [];
        if ($estadoFiltro !== '') {
            $condicion .= ' AND p.estado_correo = ?';
            $tipos = 's';
            $params = [$estadoFiltro];
        }
        $datos['pedidos'] = obtener_pedidos($conexion, $condicion, $tipos, $params, 200);
        $datos['total'] = array_sum(array_column($datos['pedidos'], 'total'));
    } elseif ($seccion === 'albumes') {
        $albumes = top_albumes($conexion, $condicionPeriodo, $orden, 0);
        $datos['vendidos'] = array_values(
            array_filter($albumes, static fn($a) => (int) $a['unidades'] > 0)
        );
        $datos['sin_ventas'] = array_values(
            array_filter($albumes, static fn($a) => (int) $a['unidades'] === 0)
        );
    }
} catch (mysqli_sql_exception $e) {
    error_log('LucidDream: error en el panel de administración: ' . $e->getMessage());
    $error = true;
} finally {
    $conexion->close();
}

$mostrarFiltroPeriodo = in_array($seccion, ['resumen', 'pedidos', 'albumes'], true);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title>Lucid Dream | Administración</title>

    <!-- Links a Estilos -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/account.css?v=3">
    <link rel="stylesheet" href="css/admin.css?v=1">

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
         PANEL DE ADMINISTRACIÓN
         ========================================== -->

    <main>

        <section class="login account-page">

            <div class="wrapper account-dashboard admin-dashboard">

                <div class="account-topbar">
                    <span class="account-eyebrow">LUCID DREAM / ADMINISTRACIÓN</span>
                    <a href="login.php" class="account-back-link">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span>
                        Volver a mi cuenta
                    </a>
                </div>

                <div class="account-profile-heading">
                    <div class="account-avatar" aria-hidden="true">
                        <span class="material-symbols-rounded">admin_panel_settings</span>
                    </div>
                    <div class="account-heading-text">
                        <p class="account-greeting">Panel de administración</p>
                        <h1><span><?= e($secciones[$seccion][0]) ?></span></h1>
                        <p class="account-subtitle">
                            Datos de pedidos simulados. No representan cobros reales.
                        </p>
                    </div>
                </div>

                <nav class="admin-tabs" aria-label="Secciones del panel">
                    <?php foreach ($secciones as $clave => [$nombre, $icono]): ?>
                        <?php
                        $urlSeccion = url_admin(
                            ['seccion' => $clave, 'q' => null, 'estado' => null, 'orden' => null]
                        );
                        ?>
                        <a href="<?= e($urlSeccion) ?>"
                            class="admin-tab<?= activo($clave === $seccion) ?>"
                            <?= $clave === $seccion ? 'aria-current="page"' : '' ?>>
                            <span class="material-symbols-rounded"
                                aria-hidden="true"><?= e($icono) ?></span>
                            <?= e($nombre) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <?php if ($mostrarFiltroPeriodo): ?>
                    <div class="admin-filters" role="group" aria-label="Periodo">
                        <?php foreach ($periodos as $clave => [$nombre]): ?>
                            <a href="<?= e(url_admin(['periodo' => $clave])) ?>"
                                class="admin-chip<?= activo($clave === $periodo) ?>">
                                <?= e($nombre) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <p class="account-email-notice" role="alert">
                        No fue posible cargar la información.
                        Revisa el registro de errores de PHP.
                    </p>

                <?php elseif ($seccion === 'resumen'): ?>
                    <?php
                    $kpi = $datos['kpi'];
                    $numPedidos = (int) $kpi['pedidos'];
                    $ticket = $numPedidos > 0 ? (float) $kpi['total'] / $numPedidos : 0;
                    $maxDia = max(array_column($datos['grafica'], 'total')) ?: 1;
                    $fallidos = $datos['fallidos'];
                    $textoFallidos = $fallidos . ($fallidos === 1 ? ' pedido' : ' pedidos');
                    $urlFallidos = url_admin(['seccion' => 'pedidos', 'estado' => 'fallido']);
                    ?>
                    <div class="orders-summary admin-kpis">
                        <div>
                            <span>Total vendido</span>
                            <strong><?= e(moneda($kpi['total'])) ?></strong>
                        </div>
                        <div>
                            <span>Pedidos</span>
                            <strong><?= $numPedidos ?></strong>
                        </div>
                        <div>
                            <span>Ticket promedio</span>
                            <strong><?= e(moneda($ticket)) ?></strong>
                        </div>
                        <div>
                            <span>Álbumes vendidos</span>
                            <strong><?= $datos['unidades'] ?></strong>
                        </div>
                        <div>
                            <span>Usuarios registrados</span>
                            <strong><?= $datos['usuarios'] ?></strong>
                        </div>
                        <div>
                            <span>Compradores</span>
                            <strong><?= (int) $kpi['compradores'] ?></strong>
                        </div>
                    </div>

                    <?php if ($fallidos > 0): ?>
                        <a class="admin-alert" href="<?= e($urlFallidos) ?>">
                            <span class="material-symbols-rounded" aria-hidden="true">warning</span>
                            <?= $textoFallidos ?> sin correo enviado en este periodo.
                        </a>
                    <?php endif; ?>

                    <section class="account-details-card admin-card">
                        <div class="account-section-heading">
                            <span class="material-symbols-rounded"
                                aria-hidden="true">bar_chart</span>
                            <div>
                                <h2>Ventas por día</h2>
                                <p>Últimos 14 días</p>
                            </div>
                        </div>
                        <div class="admin-chart" role="img"
                            aria-label="Gráfica de ventas de los últimos 14 días">
                            <?php foreach ($datos['grafica'] as $dia): ?>
                                <?php
                                $altura = $dia['total'] > 0
                                    ? max(4, round($dia['total'] / $maxDia * 100))
                                    : 0;
                                $fecha = strtotime($dia['dia']);
                                $titulo = date('d/m', $fecha) . ': ' . moneda($dia['total'])
                                    . ' (' . $dia['pedidos'] . ' pedidos)';
                                ?>
                                <div class="admin-chart-col" title="<?= e($titulo) ?>">
                                    <div class="admin-chart-bar"
                                        style="height: <?= (int) $altura ?>%"></div>
                                    <span><?= e(date('d', $fecha)) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <div class="admin-columns">
                        <section class="account-details-card admin-card">
                            <div class="account-section-heading">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">schedule</span>
                                <div><h2>Pedidos recientes</h2></div>
                            </div>
                            <?php if (!$datos['recientes']): ?>
                                <p class="admin-empty">Sin pedidos en este periodo.</p>
                            <?php else: ?>
                                <ul class="admin-mini-list">
                                    <?php foreach ($datos['recientes'] as $pedido): ?>
                                        <li>
                                            <div>
                                                <strong>
                                                    #<?= (int) $pedido['id'] ?> ·
                                                    <?= e($pedido['usuario']) ?>
                                                </strong>
                                                <span><?= e(fecha_corta($pedido['fecha'])) ?></span>
                                            </div>
                                            <strong><?= e(moneda($pedido['total'])) ?></strong>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <a class="account-explore-link"
                                    href="<?= e(url_admin(['seccion' => 'pedidos'])) ?>">
                                    Ver todas las ventas
                                    <span class="material-symbols-rounded"
                                        aria-hidden="true">arrow_forward</span>
                                </a>
                            <?php endif; ?>
                        </section>

                        <section class="account-details-card admin-card">
                            <div class="account-section-heading">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">trophy</span>
                                <div><h2>Más vendidos</h2></div>
                            </div>
                            <?php if (!$datos['top']): ?>
                                <p class="admin-empty">Sin ventas en este periodo.</p>
                            <?php else: ?>
                                <ul class="admin-mini-list">
                                    <?php foreach ($datos['top'] as $i => $album): ?>
                                        <li>
                                            <span class="admin-rank"><?= $i + 1 ?></span>
                                            <img src="<?= e(portada($album['imagen'])) ?>" alt=""
                                                width="40" height="40" loading="lazy">
                                            <div>
                                                <strong><?= e($album['album']) ?></strong>
                                                <span><?= e($album['artista']) ?></span>
                                            </div>
                                            <strong><?= (int) $album['unidades'] ?> u.</strong>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <a class="account-explore-link"
                                    href="<?= e(url_admin(['seccion' => 'albumes'])) ?>">
                                    Ver ranking completo
                                    <span class="material-symbols-rounded"
                                        aria-hidden="true">arrow_forward</span>
                                </a>
                            <?php endif; ?>
                        </section>
                    </div>

                <?php elseif ($seccion === 'usuarios' && $usuarioDetalleId > 0): ?>
                    <a class="account-explore-link admin-back"
                        href="<?= e(url_admin(['seccion' => 'usuarios'])) ?>">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span>
                        Todos los usuarios
                    </a>
                    <?php if (!$datos['usuario']): ?>
                        <p class="admin-empty">El usuario no existe.</p>
                    <?php else: ?>
                        <?php $u = $datos['usuario']; ?>
                        <section class="account-details-card admin-card admin-user-card">
                            <div class="account-section-heading">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">person</span>
                                <div>
                                    <h2><?= e($u['user']) ?>
                                        <?php if ($u['rol'] === 'admin'): ?>
                                            <span class="admin-badge">Admin</span>
                                        <?php endif; ?>
                                    </h2>
                                    <p><?= e($u['email'] ?? 'Sin correo') ?></p>
                                </div>
                            </div>
                            <div class="orders-summary">
                                <div>
                                    <span>Pedidos</span>
                                    <strong><?= (int) $u['pedidos'] ?></strong>
                                </div>
                                <div>
                                    <span>Total gastado</span>
                                    <strong><?= e(moneda($u['gastado'])) ?></strong>
                                </div>
                                <div>
                                    <span>ID</span>
                                    <strong>#<?= (int) $u['id'] ?></strong>
                                </div>
                            </div>
                        </section>
                        <?php if (!$datos['pedidos']): ?>
                            <p class="admin-empty">Este usuario aún no tiene pedidos.</p>
                        <?php else: ?>
                            <div class="orders-list">
                                <?php foreach ($datos['pedidos'] as $pedido): ?>
                                    <?php include 'includes/pedido-card.php'; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                <?php elseif ($seccion === 'usuarios'): ?>
                    <form class="admin-search" method="get" action="admin.php" role="search">
                        <input type="hidden" name="seccion" value="usuarios">
                        <div class="account-email-field">
                            <span class="material-symbols-rounded" aria-hidden="true">search</span>
                            <input type="search" name="q" value="<?= e($busqueda) ?>"
                                placeholder="Buscar por usuario o correo" maxlength="100"
                                aria-label="Buscar usuarios">
                        </div>
                        <button type="submit" class="admin-button">Buscar</button>
                    </form>

                    <?php if (!$datos['usuarios']): ?>
                        <p class="admin-empty">No se encontraron usuarios.</p>
                    <?php else: ?>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Correo</th>
                                        <th class="num">Pedidos</th>
                                        <th class="num">Gastado</th>
                                        <th>Último pedido</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datos['usuarios'] as $u): ?>
                                        <?php
                                        $url = url_admin([
                                            'seccion' => 'usuarios',
                                            'q' => null,
                                            'id' => (int) $u['id'],
                                        ]);
                                        ?>
                                        <tr>
                                            <td>
                                                <a href="<?= e($url) ?>"><?= e($u['user']) ?></a>
                                                <?php if ($u['rol'] === 'admin'): ?>
                                                    <span class="admin-badge">Admin</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="<?= $u['email'] === null ? 'muted' : '' ?>">
                                                <?= e($u['email'] ?? 'Sin correo') ?>
                                            </td>
                                            <td class="num"><?= (int) $u['pedidos'] ?></td>
                                            <td class="num"><?= e(moneda($u['gastado'])) ?></td>
                                            <td class="<?= $u['ultimo'] === null ? 'muted' : '' ?>">
                                                <?= e(fecha_corta($u['ultimo']) ?: '—') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                <?php elseif ($seccion === 'pedidos'): ?>
                    <div class="admin-filters" role="group" aria-label="Estado del correo">
                        <a href="<?= e(url_admin(['estado' => null])) ?>"
                            class="admin-chip<?= activo($estadoFiltro === '') ?>">
                            Todos los estados
                        </a>
                        <?php foreach (ESTADOS_CORREO as $clave => $nombre): ?>
                            <a href="<?= e(url_admin(['estado' => $clave])) ?>"
                                class="admin-chip<?= activo($clave === $estadoFiltro) ?>">
                                <?= e($nombre) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!$datos['pedidos']): ?>
                        <p class="admin-empty">No hay pedidos con estos filtros.</p>
                    <?php else: ?>
                        <p class="admin-count">
                            <?= count($datos['pedidos']) ?> pedidos ·
                            <?= e(moneda($datos['total'])) ?>
                            <?php if (count($datos['pedidos']) >= 200): ?>
                                (se muestran los 200 más recientes)
                            <?php endif; ?>
                        </p>
                        <div class="orders-list">
                            <?php $mostrarUsuario = true; ?>
                            <?php foreach ($datos['pedidos'] as $pedido): ?>
                                <?php include 'includes/pedido-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif ($seccion === 'albumes'): ?>
                    <div class="admin-filters" role="group" aria-label="Ordenar por">
                        <a href="<?= e(url_admin(['orden' => null])) ?>"
                            class="admin-chip<?= activo($orden === 'unidades') ?>">
                            Por unidades
                        </a>
                        <a href="<?= e(url_admin(['orden' => 'ingresos'])) ?>"
                            class="admin-chip<?= activo($orden === 'ingresos') ?>">
                            Por ingresos
                        </a>
                    </div>

                    <?php if (!$datos['vendidos']): ?>
                        <p class="admin-empty">Sin ventas en este periodo.</p>
                    <?php else: ?>
                        <?php $maxValor = (float) $datos['vendidos'][0][$orden] ?: 1; ?>
                        <ol class="admin-ranking">
                            <?php foreach ($datos['vendidos'] as $i => $album): ?>
                                <?php
                                $ancho = (int) round((float) $album[$orden] / $maxValor * 100);
                                $veces = (int) $album['pedidos'];
                                $enPedidos = $veces . ($veces === 1 ? ' pedido' : ' pedidos');
                                ?>
                                <li class="<?= $i < 3 ? 'is-podium' : '' ?>">
                                    <span class="admin-rank"><?= $i + 1 ?></span>
                                    <img src="<?= e(portada($album['imagen'])) ?>"
                                        alt="Portada de <?= e($album['album']) ?>"
                                        width="56" height="56" loading="lazy">
                                    <div class="admin-ranking-info">
                                        <strong><?= e($album['album']) ?></strong>
                                        <span>
                                            <?= e($album['artista']) ?> · en <?= $enPedidos ?>
                                        </span>
                                        <div class="admin-ranking-bar">
                                            <div style="width: <?= $ancho ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="admin-ranking-values">
                                        <strong><?= (int) $album['unidades'] ?> u.</strong>
                                        <span><?= e(moneda($album['ingresos'])) ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>

                    <?php if ($datos['sin_ventas']): ?>
                        <section class="account-details-card admin-card admin-no-sales">
                            <div class="account-section-heading">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">inventory_2</span>
                                <div>
                                    <h2>Sin ventas</h2>
                                    <p>
                                        <?= count($datos['sin_ventas']) ?> álbumes sin ventas
                                        en este periodo
                                    </p>
                                </div>
                            </div>
                            <ul class="admin-chip-list">
                                <?php foreach ($datos['sin_ventas'] as $album): ?>
                                    <li>
                                        <?= e($album['album']) ?>
                                        <span>· <?= e($album['artista']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endif; ?>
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
