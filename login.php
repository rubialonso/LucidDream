<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Cuenta</title>

    <link rel="stylesheet" href="css/style.css">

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

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        include "php/conexion.php";

        $username = $conexion->real_escape_string($_POST["user"]);
        $password = $conexion->real_escape_string($_POST["contrasena"]);

        $sql = "SELECT * FROM usuarios
                WHERE user='$username'
                AND password='$password'";

        $result = $conexion->query($sql);

        if ($result->num_rows > 0) {

            echo "
            <div class='alert'>
                Login exitoso.
                Revisa las <a href='ventas.html'>ventas</a>.
            </div>";

        } else {

            echo "
            <div class='alert'>
                Usuario o contraseña incorrectos.
            </div>";

        }

        $conexion->close();
    }

    ?>

    <!-- =========================================
                    LOGIN
    ========================================== -->

    <main>

        <section class="login">

            <div class="wrapper">

                <form action="login.php" method="post">

                    <h1>Login</h1>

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
                            required>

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

            </div>

        </section>

    </main>

    <!-- =========================================
                    FOOTER
    ========================================== -->

    <footer>

        <div class="footer-content">

            <h3>LUCID DREAM</h3>

            <p>¡Visítanos en nuestras redes sociales!</p>

            <ul class="socials">

                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin-square"></i></a></li>

            </ul>

        </div>

        <div class="footer-bottom">

            <p>
                Copyright &copy;2024 Lucid Dream.
                Designed by
                <span>LucidDreamTeam</span>
            </p>

        </div>

    </footer>

    <script src="js/functions.js"></script>

</body>

</html>