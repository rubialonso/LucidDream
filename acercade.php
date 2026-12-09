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
    <link rel="stylesheet" href="css/acerca.css">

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
         CONTENIDO
         ========================================== -->

    <main>

        <!-- Banner -->
        <?php include 'includes/banner.php'; ?>
        <?php echo banner("banner-ad", "ACERCA DE"); ?>

        <div class="about-page">

        <!-- Principios -->
        <section class="about-panel">

            <span class="about-tag">Nuestra esencia</span>

            <h2 class="about-statement">
                Lucid Dream nace de una idea simple:
                <span>la música se disfruta más</span>
                cuando es fácil de encontrar.
                Conectamos a cada fan con lo que ama escuchar.
            </h2>

            <div class="about-grid">

                <article class="about-card">
                    <div class="about-icon">
                        <span class="material-symbols-rounded">flag</span>
                    </div>
                    <h3>Misión</h3>
                    <p>
                        Ofrecer un acceso fácil y directo a una amplia
                        variedad de álbumes de todos los géneros y orígenes.
                    </p>
                </article>

                <article class="about-card">
                    <div class="about-icon">
                        <span class="material-symbols-rounded">visibility</span>
                    </div>
                    <h3>Visión</h3>
                    <p>
                        Ser la plataforma líder en música, con una experiencia
                        de compra única y emocionante para cada fan.
                    </p>
                </article>

                <article class="about-card">
                    <div class="about-icon">
                        <span class="material-symbols-rounded">favorite</span>
                    </div>
                    <h3>Valores</h3>
                    <p>
                        Pasión por la música, honestidad, calidad en el
                        servicio y respeto por quienes nos eligen.
                    </p>
                </article>

            </div>

        </section>

        <!-- Compromiso -->
        <section class="about-closing">

            <span class="about-tag about-tag--dark">Nuestro compromiso</span>

            <h2 class="about-statement about-statement--light">
                Productos originales, envíos confiables
                <span>y atención cercana en cada pedido.</span>
            </h2>

            <a href="productos.php" class="about-button">
                Ver productos
                <span class="material-symbols-rounded">arrow_forward</span>
            </a>

        </section>

        </div>

    </main>

    <!-- ==========================================
         FOOTER
         ========================================== -->

    <?php include 'includes/footer.php'; ?>

    <script src="js/functions.js"></script>
    <script src="js/slider.js"></script>

</body>

</html>
