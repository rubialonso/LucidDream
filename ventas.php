<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Ventas</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/prod.css">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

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
                    CONTENIDO
    ========================================== -->

    <main>

        <!-- Banner -->

        <?php include 'includes/banner.php'; ?>
        <?php echo banner("banner-ventas", "VENTAS"); ?>

                <h1>VENTAS</h1>

            </div>

        </section>

        <!-- Tabla de ventas -->

        <section class="ventas">

            <table id="tabla-ventas">

                <thead>

                    <tr>

                        <th>Fecha y Hora</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>

                    </tr>

                </thead>

                <tbody>

                    <!-- Las ventas se agregarán dinámicamente -->

                </tbody>

            </table>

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
                Designed by <span>LucidDreamTeam</span>
            </p>

        </div>

    </footer>

    <!-- =========================================
                    SCRIPTS
    ========================================== -->

    <script src="js/functions.js"></script>
    <script src="js/slider.js"></script>
    <script src="js/ventas.js"></script>

</body>

</html>