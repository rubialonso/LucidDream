<?php
require_once __DIR__ . '/php/sesion.php';
if (!empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$errorRegistro = '';
$correo = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['user'] ?? ''));
    $correo = strtolower($correo);
    $password = (string) ($_POST['contrasena'] ?? '');

    if ($username === '' || $correo === '' || $password === '') {
        $errorRegistro = 'Completa todos los campos.';
    } elseif (strlen($username) > 100) {
        $errorRegistro = 'El nombre de usuario es demasiado largo.';
    } elseif (strlen($correo) > 254 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errorRegistro = 'Ingresa un correo electrónico válido.';
    } elseif (strlen($password) < 8) {
        $errorRegistro = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        require_once __DIR__ . '/php/conexion.php';

        $stmt = $conexion->prepare('SELECT id FROM usuarios WHERE user = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username, $correo);
        $stmt->execute();
        $existente = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existente) {
            $errorRegistro = 'El nombre de usuario o correo electrónico ya está registrado.';
        } else {
            $registrado = false;
            $nuevoId = 0;
            $insertar = null;

            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insertar = $conexion->prepare('INSERT INTO usuarios (user, email, password) VALUES (?, ?, ?)');
                $insertar->bind_param('sss', $username, $correo, $hash);
                $registrado = $insertar->execute();
                if ($registrado) {
                    $nuevoId = (int) $conexion->insert_id;
                }
            } catch (mysqli_sql_exception $e) {
                $errorRegistro = (int) $e->getCode() === 1062
                    ? 'El nombre de usuario o correo electrónico ya está registrado.'
                    : 'No se pudo registrar el usuario.';
            } finally {
                if ($insertar !== null) {
                    $insertar->close();
                }
            }

            if ($registrado) {
                $conexion->close();
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $nuevoId;
                $_SESSION['usuario_nombre'] = $username;
                $_SESSION['ultimo_acceso'] = time();
                header('Location: login.php');
                exit;
            }

            if ($errorRegistro === '') {
                $errorRegistro = 'No se pudo registrar el usuario.';
            }
        }

        $conexion->close();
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
                REGISTRO DE USUARIO
    ========================================== -->

    <?php if ($errorRegistro !== ''): ?>
        <div class="alert" role="alert"><?= htmlspecialchars($errorRegistro, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <!-- =========================================
                    FORMULARIO
    ========================================== -->

    <main>

        <section class="sign-up">

            <div class="wrapper">

                <form action="sign-up.php" method="POST">

                    <h1>Sign Up</h1>

                    <div class="input-box">
                        <input
                            type="text"
                            name="user"
                            autocomplete="username"
                            maxlength="100"
                            value="<?= htmlspecialchars((string) ($_POST['user'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Username"
                            required>
                    </div>

                    <div class="input-box">
                        <input
                            type="email"
                            name="email"
                            placeholder="Correo electrónico"
                            value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="email"
                            maxlength="254"
                            required>
                    </div>

                    <div class="input-box">
                        <input
                            type="password"
                            name="contrasena"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Password"
                            id="contrasena"
                            required>

                            <i class='bx bx-hide toggle-password' onclick="togglePassword('contrasena', this)"></i>
                    </div>

                    <button class="btn" type="submit">
                        Sign Up
                    </button>

                    <div class="register-link">
                        <p>
                            ¿Ya tienes una cuenta?
                            <a href="login.php">Ingresa</a>
                        </p>
                    </div>

                </form>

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