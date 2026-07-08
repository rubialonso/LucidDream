<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lucid Dream | Productos</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/prod.css">

    <!-- Material Symbols -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer">

</head>

<body>

    <!-- =========================================
                    HEADER
    ========================================== -->

    <header>

        <h1 class="logo_text">Lucid Dream</h1>

    </header>

    <!-- =========================================
                    NAVBAR
    ========================================== -->

    <nav>

        <ul class="sidebar">

            <li onclick="hideSidebar()">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        height="26"
                        viewBox="0 96 960 960"
                        width="26">
                        <path d="m249 849-42-42 231-231-231-231 42-42
                        231 231 231-231 42 42-231 231 231 231-42
                        42-231-231-231 231Z"/>
                    </svg>
                </a>
            </li>

            <li><a href="index.html">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="acercade.html">Acerca de</a></li>
            <li><a href="login.php">Cuenta</a></li>

        </ul>

        <ul>

            <li class="hideOnMobile"><a href="index.html">Inicio</a></li>
            <li class="hideOnMobile"><a href="productos.php">Productos</a></li>
            <li class="hideOnMobile"><a href="acercade.html">Acerca de</a></li>
            <li class="hideOnMobile"><a href="login.php">Cuenta</a></li>

            <li class="menu-button" onclick="showSidebar()">

                <a href="#">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        height="26"
                        viewBox="0 96 960 960"
                        width="26">

                        <path d="M120 816v-60h720v60H120Zm0-210v-60h720v60H120Zm0-210v-60h720v60H120Z"/>

                    </svg>

                </a>

            </li>

        </ul>

    </nav>

    <!-- =========================================
                    CONTENIDO
    ========================================== -->

    <main>

        <!-- Banner -->

        <section class="banner-prod">

            <div class="content-banner">

                <h1>PRODUCTOS</h1>

            </div>

        </section>

        <!-- =========================================
            CONSULTA A LA BASE DE DATOS
        ========================================== -->

        <?php

        include 'php/conexion.php';

        $albumes = array();

        $sql = "SELECT album, artista, precio
                FROM productos
                WHERE id <= 15";

        $result = $conexion->query($sql);

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

                $album_actual = array(
                    "album"   => $row["album"],
                    "artista" => $row["artista"],
                    "precio"  => $row["precio"]
                );

                $albumes[] = $album_actual;

            }

        } else {

            echo "No se encontraron datos para los ID especificados.";

        }

        $conexion->close();

        ?>

        <!-- =========================================
                    PRODUCTOS
        ========================================== -->

        <section class="contenedor">

            <!-- Catálogo -->

            <div class="contenedor-items">

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[0]["album"] ?></span>

                    <img src="img/albums/album1.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[0]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[0]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[1]["album"] ?></span>

                    <img src="img/albums/album2.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[1]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[1]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[2]["album"] ?></span>

                    <img src="img/albums/album3.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[2]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[2]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[3]["album"] ?></span>

                    <img src="img/albums/album4.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[3]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[3]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[4]["album"] ?></span>

                    <img src="img/albums/album5.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[4]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[4]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>
                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[5]["album"] ?></span>

                    <img src="img/albums/album6.png"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[5]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[5]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[6]["album"] ?></span>

                    <img src="img/albums/album7.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[6]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[6]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[7]["album"] ?></span>

                    <img src="img/albums/album8.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[7]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[7]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[8]["album"] ?></span>

                    <img src="img/albums/album9.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[8]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[8]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[9]["album"] ?></span>

                    <img src="img/albums/album10.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[9]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[9]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[10]["album"] ?></span>

                    <img src="img/albums/album11.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[10]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[10]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[11]["album"] ?></span>

                    <img src="img/albums/album12.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[11]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[11]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[12]["album"] ?></span>

                    <img src="img/albums/album13.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[12]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[12]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[13]["album"] ?></span>

                    <img src="img/albums/album14.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[13]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[13]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

                <div class="item">

                    <span class="titulo-item"><?php echo $albumes[14]["album"] ?></span>

                    <img src="img/albums/album15.jpg"
                        alt=""
                        class="img-item">

                    <span class="artista-item"><?php echo $albumes[14]["artista"] ?></span>

                    <span class="precio-item">
                        <?php echo "$".$albumes[14]["precio"] ?>
                    </span>

                    <button class="boton-item">
                        Agregar al Carrito
                    </button>

                </div>

            </div>

            <!-- =========================================
                        CARRITO
            ========================================== -->

            <aside class="carrito" id="carrito">

                <div class="header-carrito">

                    <h2>Tu Carrito</h2>

                </div>

                <div class="carrito-items">

                </div>

                <div class="carrito-total">

                    <div class="fila">

                        <strong>Tu Total</strong>

                        <span class="carrito-precio-total">

                            $120.000,00

                        </span>

                    </div>

                    <button class="btn-pagar">

                        Pagar
                        <i class="fa-solid fa-bag-shopping"></i>

                    </button>

                </div>

            </aside>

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

                <li>
                    <a href="#">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa-brands fa-linkedin"></i>
                    </a>
                </li>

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
    <script src="js/carrito.js"></script>

</body>

</html>