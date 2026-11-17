<?php
require_once __DIR__ . '/php/sesion.php';
if (!empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$errorRegistro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['user'] ?? ''));
    $password = (string) ($_POST['contrasena'] ?? '');
    if ($username === '' || $password === '') {
        $errorRegistro = 'Completa todos los campos.';
    } elseif (strlen($username) > 100) {
        $errorRegistro = 'El nombre de usuario es demasiado largo.';
    } elseif (strlen($password) < 8) {
        $errorRegistro = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        require_once __DIR__ . '/php/conexion.php';
        $stmt = $conexion->prepare('SELECT id FROM usuarios WHERE user = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $existente = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($existente) {
            $errorRegistro = 'El nombre de usuario ya está en uso.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare('INSERT INTO usuarios (user, password) VALUES (?, ?)');
            $stmt->bind_param('ss', $username, $hash);
            if ($stmt->execute()) {
                $nuevoId = (int) $conexion->insert_id;
                $stmt->close();
                $conexion->close();
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $nuevoId;
                $_SESSION['usuario_nombre'] = $username;
                $_SESSION['ultimo_acceso'] = time();
                header('Location: login.php');
                exit;
            }
            $errorRegistro = 'No se pudo registrar el usuario.';
            $stmt->close();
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
                            placeholder="Username"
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