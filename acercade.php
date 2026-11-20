<?php require_once __DIR__ . '/php/sesion.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Acerca de</title>

    <!-- Links a Estilos -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/components.css">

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
        <?php echo banner("banner-ad", "ACERCA DE"); ?>

        <!-- Tarjetas -->

        <section class="cards-section">

            <div class="card">

                <h3>Team</h3>

                <p>Carmen Rubí Alonso Ortiz</p>
                <p>Karina Celeste Hernández Pérez</p>
                <p>Andre Karim Quiñonez Juárez</p>
                <p>Daniel Yaaziel Ramos Aguilera</p>
                <p>Mónica del Rocío Gutiérrez Rodríguez</p>

            </div>

            <div class="card">

                <h3>Visión</h3>

                <p>
                    Ser la plataforma líder en la distribución de música,
                    conectando a los fans con sus artistas favoritos mediante
                    una experiencia de compra única y emocionante.
                </p>

            </div>

            <div class="card">

                <h3>Playlist</h3>

                <iframe
                    style="border-radius:12px"
                    src="https://open.spotify.com/embed/playlist/4TiaAuHPvQVOIhELPOJ8dJ?utm_source=generator"
                    width="90%"
                    height="200"
                    frameborder="0"
                    allowfullscreen=""
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                    loading="lazy">
                </iframe>

            </div>

            <div class="card">

                <h3>Misión</h3>

                <p>
                    Ofrecer a los amantes de la música un acceso fácil y
                    directo a una amplia variedad de álbumes de artistas
                    de todos los géneros y orígenes.
                </p>

            </div>

            <div class="card">

                <h3>Conócenos mejor</h3>

                <p>
                    Estudiantes de Ingeniería de Software de la
                    Universidad Autónoma de Zacatecas.
                </p>

            </div>

            <div class="card">

                <h3>Gracias</h3>

                <p>
                    Apreciamos tu preferencia por Lucid Dream.
                </p>

            </div>

        </section>

    </main>

    <!-- =========================================
                    FOOTER
    ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <script src="js/functions.js"></script>
    <script src="js/slider.js"></script>

</body>

</html>