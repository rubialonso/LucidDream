<!DOCTYPE html>
<html lang="en">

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

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        include 'php/conexion.php';

        $username = $conexion->real_escape_string($_POST['user']);
        $password = $conexion->real_escape_string($_POST['contrasena']);

        $sql = "SELECT * FROM usuarios WHERE user='$username'";
        $result = $conexion->query($sql);

        if ($result->num_rows > 0) {

            echo "<div class='alert'>
                    El nombre de usuario ya está en uso.
                  </div>";

        } else {

            $sql = "INSERT INTO usuarios (user,password)
                    VALUES('$username','$password')";

            if ($conexion->query($sql)) {

                echo "<div class='alert'>
                        Registro exitoso.
                        Ahora puedes
                        <a href='login.php'>iniciar sesión</a>.
                      </div>";

            } else {

                echo "<div class='alert'>
                        Error al registrar usuario.
                      </div>";

            }

        }

        $conexion->close();

    }

    ?>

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