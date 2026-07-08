<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Fuente Gallery Modern Preload -->
    <link rel="preload"
        href="fonts/gallerymodern.ttf"
        as="font"
        type="font/ttf"
        crossorigin>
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

        <section class="banner">

            <div class="content-banner">
                <h1>LUCID DREAM</h1>
            </div>

        </section>

        <!-- Slider -->

        <section class="vinilos-slider">

            <div class="vinilos-text">
                <h2>Descubre tu próximo álbum favorito</h2>
            </div>

            <div class="container">

                <div class="slider-wrapper">

                    <button id="prev-slide"
                            class="slide-button material-symbols-rounded">
                        chevron_left
                    </button>

                    <ul class="image-list">

                        <img class="image-item" src="img/slider/vinil01.gif" alt="Vinilo 1">
                        <img class="image-item" src="img/slider/vinil02.gif" alt="Vinilo 2">
                        <img class="image-item" src="img/slider/vinil03.gif" alt="Vinilo 3">
                        <img class="image-item" src="img/slider/vinil04.gif" alt="Vinilo 4">
                        <img class="image-item" src="img/slider/vinil05.gif" alt="Vinilo 5">
                        <img class="image-item" src="img/slider/vinil06.gif" alt="Vinilo 6">
                        <img class="image-item" src="img/slider/vinil07.gif" alt="Vinilo 7">
                        <img class="image-item" src="img/slider/vinil08.gif" alt="Vinilo 8">
                        <img class="image-item" src="img/slider/vinil09.gif" alt="Vinilo 9">

                    </ul>

                    <button id="next-slide"
                            class="slide-button material-symbols-rounded">
                        chevron_right
                    </button>

                </div>

                <div class="slider-scrollbar">
                    <div class="scrollbar-track">
                        <div class="scrollbar-thumb"></div>
                    </div>
                </div>

            </div>

        </section>

        <!-- Información -->

        <section class="section-informacion">

            <div class="skewed">

                <div class="text">
                    <h2>Tu Música, Tu Estilo</h2>

                    <p>
                        Explora nuestra colección de discos que abarca una variedad de géneros musicales.
                        Cada género, cada estilo, en un solo lugar.
                        <br>
                        ¡Descubre tu próximo disco favorito hoy mismo!
                    </p>
                </div>

                <div class="image">
                    <img src="img/generos.jpg"
                         alt="Géneros musicales"
                         class="img-info">
                </div>

            </div>

            <div class="skewed skewed-left">

                <div class="image">
                    <img src="img/equipo.jpg"
                         alt="Equipo"
                         class="img-info">
                </div>

                <div class="text">
                    <h2>Nuestro Equipo Confiable</h2>

                    <p>
                        Detrás de cada disco que encuentras en nuestra tienda hay un equipo apasionado y dedicado.
                        <br>
                        Nos enorgullece seleccionar cuidadosamente cada álbum para ofrecer la mejor calidad.
                    </p>
                </div>

            </div>

            <div class="skewed">

                <div class="text">
                    <h2>Envíos Rápidos y de Calidad</h2>

                    <p>
                        Recibe tus discos favoritos en tiempo récord.
                        En Lucid Dream entendemos la emoción de recibir un nuevo álbum.
                    </p>
                </div>

                <div class="image">
                    <img src="img/envio.jpg"
                         alt="Envíos"
                         class="img-info">
                </div>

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
                Designed by <span>LucidDreamTeam</span>
            </p>
        </div>

    </footer>

    <script src="js/functions.js"></script>
    <script src="js/slider.js"></script>

</body>

</html>