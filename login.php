<?php
require_once __DIR__ . '/php/sesion.php';
require_once __DIR__ . '/php/formato.php';

$errorLogin = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_SESSION['usuario_id'])) {
    $username = trim((string) ($_POST['user'] ?? ''));
    $password = (string) ($_POST['contrasena'] ?? '');

    if ($username === '' || $password === '') {
        $errorLogin = 'Ingresa tu usuario y contraseña.';
    } else {
        require_once __DIR__ . '/php/conexion.php';
        $stmt = $conexion->prepare(
            'SELECT id, user, password FROM usuarios WHERE user = ? LIMIT 1'
        );
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $usuario = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($usuario) {
                $hashGuardado = (string) $usuario['password'];
                $esHash = !empty(password_get_info($hashGuardado)['algo']);
                $valida = password_verify($password, $hashGuardado)
                    || (!$esHash && hash_equals($hashGuardado, $password));
                if ($valida) {
                    if (!$esHash || password_needs_rehash($hashGuardado, PASSWORD_DEFAULT)) {
                        $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
                        $update = $conexion->prepare(
                            'UPDATE usuarios SET password = ? WHERE id = ?'
                        );
                        if ($update) {
                            $update->bind_param('si', $nuevoHash, $usuario['id']);
                            $update->execute();
                            $update->close();
                        }
                    }
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['id'];
                    $_SESSION['usuario_nombre'] = (string) $usuario['user'];
                    $_SESSION['ultimo_acceso'] = time();
                    $conexion->close();
                    header('Location: login.php');
                    exit;
                }
            }
        }
        $conexion->close();
        $errorLogin = 'Usuario o contraseña incorrectos.';
    }
}

$correoActual = '';
$esAdmin = false;
if (!empty($_SESSION['usuario_id'])) {
    if (empty($_SESSION['csrf_email'])) {
        $_SESSION['csrf_email'] = bin2hex(random_bytes(32));
    }
    require_once __DIR__ . '/php/conexion.php';
    $stmtCorreo = $conexion->prepare('SELECT email FROM usuarios WHERE id = ? LIMIT 1');
    $idCuenta = (int) $_SESSION['usuario_id'];
    $stmtCorreo->bind_param('i', $idCuenta);
    $stmtCorreo->execute();
    $filaCorreo = $stmtCorreo->get_result()->fetch_assoc();
    $stmtCorreo->close();
    require_once __DIR__ . '/php/admin.php';
    $esAdmin = es_admin($conexion, $idCuenta);
    $conexion->close();
    $correoActual = (string) ($filaCorreo['email'] ?? '');
}

$estadosEmail = [
    'guardado' => 'Correo guardado correctamente.',
    'invalido' => 'Ingresa un correo válido.',
    'duplicado' => 'Este correo ya está asociado a otra cuenta.',
    'error' => 'No se pudo actualizar el correo. Intenta nuevamente.',
];
$mensajeEmail = $estadosEmail[(string) ($_GET['email_estado'] ?? '')] ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Cuenta</title>

    <!-- Links a Estilos -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/account.css?v=3">
    <link rel="stylesheet" href="css/admin.css?v=1">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
        rel="stylesheet">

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
         MENSAJES
         ========================================== -->

    <?php if ($errorLogin !== ''): ?>
        <div class="alert" role="alert"><?= e($errorLogin) ?></div>
    <?php elseif (isset($_GET['salio'])): ?>
        <div class="alert" role="status">Cerraste sesión correctamente.</div>
    <?php endif; ?>

    <!-- ==========================================
         LOGIN
         ========================================== -->

    <main>

        <section class="login<?= !empty($_SESSION['usuario_id']) ? ' account-page' : '' ?>">

            <div class="wrapper<?= !empty($_SESSION['usuario_id']) ? ' account-dashboard' : '' ?>">

                <?php if (!empty($_SESSION['usuario_id'])): ?>
                    <div class="account-topbar">
                        <span class="account-eyebrow">LUCID DREAM / MI CUENTA</span>
                        <span class="account-session-status">
                            <span class="account-status-dot" aria-hidden="true"></span>
                            Sesión activa
                        </span>
                    </div>

                    <div class="account-profile-heading">
                        <div class="account-avatar" aria-hidden="true">
                            <span class="material-symbols-rounded">person</span>
                        </div>
                        <div class="account-heading-text">
                            <p class="account-greeting">Tu espacio musical</p>
                            <h1>Hola, <span><?= e($_SESSION['usuario_nombre']) ?></span>.</h1>
                            <p class="account-subtitle">
                                Administra tus datos y sigue explorando tus álbumes favoritos.
                            </p>
                        </div>
                    </div>

                    <?php if ($esAdmin): ?>
                        <a href="admin.php" class="account-admin-button">
                            <span class="material-symbols-rounded"
                                aria-hidden="true">admin_panel_settings</span>
                            Panel de administración
                            <span class="material-symbols-rounded"
                                aria-hidden="true">arrow_forward</span>
                        </a>
                    <?php endif; ?>

                    <div class="account-content-grid">
                        <section class="account-details-card"
                            aria-labelledby="account-details-title">
                            <div class="account-section-heading">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">manage_accounts</span>
                                <div>
                                    <h2 id="account-details-title">Datos de tu cuenta</h2>
                                    <p>Información personal</p>
                                </div>
                            </div>

                            <div class="account-user-row">
                                <span>Nombre de usuario</span>
                                <strong><?= e($_SESSION['usuario_nombre']) ?></strong>
                            </div>

                            <div class="account-email-panel">
                                <div class="account-email-heading">
                                    <label for="email-perfil">Correo electrónico</label>
                                    <span class="account-email-state">
                                        <?= $correoActual !== '' ? 'Sin verificar' : 'Pendiente' ?>
                                    </span>
                                </div>
                                <?php if ($mensajeEmail !== ''): ?>
                                    <p class="account-email-notice" role="status">
                                        <?= e($mensajeEmail) ?>
                                    </p>
                                <?php endif; ?>

                                <form method="post" action="actualizar-email.php"
                                    class="account-email-form">
                                    <div class="account-email-field">
                                        <span class="material-symbols-rounded"
                                            aria-hidden="true">mail</span>
                                        <input type="email" id="email-perfil" name="email"
                                            value="<?= e($correoActual) ?>"
                                            placeholder="tunombre@correo.com"
                                            autocomplete="email" maxlength="254" required>
                                    </div>
                                    <input type="hidden" name="csrf_email"
                                        value="<?= e($_SESSION['csrf_email']) ?>">
                                    <button type="submit" class="btn account-save-button">
                                        Guardar cambios
                                    </button>
                                </form>
                                <p class="account-email-help">
                                    Usaremos este correo para enviarte las confirmaciones
                                    de tus pedidos simulados.
                                </p>
                            </div>
                        </section>

                        <aside class="account-discover-card"
                            aria-labelledby="account-discover-title">
                            <span class="material-symbols-rounded account-discover-icon"
                                aria-hidden="true">album</span>
                            <p class="account-card-kicker">SIGUE DESCUBRIENDO</p>
                            <h2 id="account-discover-title">
                                Tu próxima joyita musical te espera.
                            </h2>
                            <p>
                                Explora los discos disponibles y encuentra algo nuevo
                                para tu colección.
                            </p>
                            <a href="productos.php" class="account-explore-link">
                                Ver catálogo
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">arrow_forward</span>
                            </a>
                            <div class="account-upcoming">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">receipt_long</span>
                                <p>
                                    <strong>Mis pedidos</strong> Revisa el historial
                                    y el detalle de tus pedidos simulados.
                                </p>
                            </div>
                            <a href="mis-pedidos.php" class="account-orders-button">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">shopping_bag</span>
                                Ver mis pedidos
                                <span class="material-symbols-rounded account-orders-arrow"
                                    aria-hidden="true">arrow_forward</span>
                            </a>
                        </aside>
                    </div>

                    <div class="account-footer">
                        <p>¿Terminaste por ahora?</p>
                        <form action="logout.php" method="post" class="logout-form">
                            <input type="hidden" name="csrf_logout"
                                value="<?= e($_SESSION['csrf_logout']) ?>">
                            <button type="submit" class="account-logout-button">
                                <span class="material-symbols-rounded"
                                    aria-hidden="true">logout</span>
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                <form action="login.php" method="post">

                    <h1>Login</h1>

                    <div class="input-box">

                        <input
                            type="text"
                            name="user"
                            placeholder="Username"
                            autofocus
                            required>

                    </div>

                    <div class="input-box">

                        <input
                            type="password"
                            name="contrasena"
                            placeholder="Password"
                            id="contrasena"
                            required>

                        <i class='bx bx-hide toggle-password'
                            onclick="togglePassword('contrasena', this)"></i>

                    </div>

                    <button
                        type="submit"
                        class="btn"
                        name="registro">

                        Login

                    </button>

                    <div class="register-link">

                        <p>
                            ¿No tienes una cuenta?
                            <a href="sign-up.php">
                                Crea una
                            </a>
                        </p>

                    </div>

                </form>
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
