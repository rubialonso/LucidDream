<?php
require_once __DIR__ . '/php/sesion.php';

$errorLogin = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_SESSION['usuario_id'])) {
    $username = trim((string) ($_POST['user'] ?? ''));
    $password = (string) ($_POST['contrasena'] ?? '');

    if ($username === '' || $password === '') {
        $errorLogin = 'Ingresa tu usuario y contraseña.';
    } else {
        require_once __DIR__ . '/php/conexion.php';
        $stmt = $conexion->prepare('SELECT id, user, password FROM usuarios WHERE user = ? LIMIT 1');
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
                        $update = $conexion->prepare('UPDATE usuarios SET password = ? WHERE id = ?');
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

     <!-- =========================================
                    HEADER Y NAVBAR
    ========================================== -->

    <?php include 'includes/nav.php'; ?>

    <!-- =========================================
                VALIDACIÓN DE LOGIN
    ========================================== -->

    <?php if ($errorLogin !== ''): ?>
        <div class="alert" role="alert"><?= htmlspecialchars($errorLogin, ENT_QUOTES, 'UTF-8') ?></div>
    <?php elseif (isset($_GET['salio'])): ?>
        <div class="alert" role="status">Cerraste sesión correctamente.</div>
    <?php endif; ?>

    <!-- =========================================
                    LOGIN
    ========================================== -->

    <main>

        <section class="login">

            <div class="wrapper">

                <?php if (!empty($_SESSION['usuario_id'])): ?>
                    <h1>Mi cuenta</h1>
                    <p class="account-welcome">¡Hola, <strong><?= htmlspecialchars((string) $_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>!</p>
                    <p class="account-description">Tu sesión está activa. Puedes salir de esta página y regresar sin iniciar sesión otra vez.</p>
                    <a class="btn account-link" href="productos.php">Explorar productos</a>
                    <form action="logout.php" method="post" class="logout-form">
                        <input type="hidden" name="csrf_logout" value="<?= htmlspecialchars((string) $_SESSION['csrf_logout'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn logout-button">Cerrar sesión</button>
                    </form>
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
                        
                        <i class='bx bx-hide toggle-password' onclick="togglePassword('contrasena', this)"></i>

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

    <!-- =========================================
                    FOOTER
    ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <script src="js/functions.js"></script>

</body>

</html>