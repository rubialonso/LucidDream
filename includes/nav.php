<?php
$textoCuenta = !empty($_SESSION['usuario_id']) ? 'Mi cuenta' : 'Cuenta';
?>
    <!-- ==========================================
         HEADER Y NAVBAR
         ========================================== -->

    <header>

        <h1 class="logo_text">LUCID DREAM</h1>

    <nav>

        <ul class="sidebar">
            <li class="menu-button-hide" onclick="hideSidebar()">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" height="26" width="26"
                        viewBox="0 96 960 960">
                        <path d="m249 849-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"/>
                    </svg>
                </a>
            </li>

            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="acercade.php">Acerca de</a></li>
            <li><a href="login.php"><?= $textoCuenta ?></a></li>
        </ul>

        <ul>
            <li class="hideOnMobile"><a href="index.php">Inicio</a></li>
            <li class="hideOnMobile"><a href="productos.php">Productos</a></li>
            <li class="hideOnMobile"><a href="acercade.php">Acerca de</a></li>
            <li class="hideOnMobile nav-cuenta-item">
                <a href="login.php" class="nav-cuenta"><?= $textoCuenta ?></a>
            </li>

            <li class="menu-button" onclick="showSidebar()">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" height="26" width="26"
                        viewBox="0 96 960 960">
                        <path d="M120 816v-60h720v60H120Zm0-210v-60h720v60H120Zm0-210v-60h720v60H120Z"/>
                    </svg>
                </a>
            </li>
        </ul>

    </nav>

    </header>
