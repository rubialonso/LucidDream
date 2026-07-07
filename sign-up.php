<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lucid Dream | Cuenta</title>
  <link rel="stylesheet" href="css/style.css"/>
  <!-- Google Fonts Link For Icons -->
  <link
  rel="stylesheet"
  href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0"
/>
  <!---- Boxicons ----->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <!-- Icons -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  <script src="js/slider.js"></script>
  <header>
		<h1 class = "logo_text">Lucid Dream</h1>
  </header>
  <!------------------- Barra de Navegación ------------------------>
  <nav>
    <ul class="sidebar">
        <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="26" viewBox="0 96 960 960" width="26"><path d="m249 849-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"/></svg></a></li>
        <li><a href="index.html">Inicio</a></li>
        <li><a href="#">Productos</a></li>
        <li><a href="acercade.html">Acerca de</a></li>
        <li><a href="login.html">Cuenta</a></li>
      </ul>
      <ul>
        <li class="hideOnMobile"><a href="index.html">Inicio</a></li>
        <li class="hideOnMobile"><a href="#">Productos</a></li>
        <li class="hideOnMobile"><a href="acercade.html">Acerca de</a></li>
        <li class="hideOnMobile"><a href="login.html">Cuenta</a></li>
        <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="26" viewBox="0 96 960 960" width="26"><path d="M120 816v-60h720v60H120Zm0-210v-60h720v60H120Zm0-210v-60h720v60H120Z"/></svg></a></li>
      </ul>
  </nav>

  <script src="js/functions.js"></script>

<!---------------------------- Verificación y Agregación de datos --------------------------->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Incluir el archivo de conexión
    include 'php/conexion.php';

    // Recoger datos del formulario
    $username = $_POST['user'];
    $password = $_POST['contrasena'];
    
    // Escapar entradas para prevenir inyecciones SQL
    $username = $conexion->real_escape_string($username);
    $password = $conexion->real_escape_string($password);

    // Verificar si el usuario ya existe
    $sql = "SELECT * FROM usuarios WHERE user='$username'";
    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
      echo "<div class='alert'>
      El nombre de usuario ya está en uso.
    </div>";
    } else {
        // Insertar nuevo usuario en la base de datos
        $sql = "INSERT INTO usuarios (user, password) VALUES ('$username', '$password')";
        
        if ($conexion->query($sql) === TRUE) {
          echo "<div class='alert'>
          Registro exitoso. Ahora puedes <a href='login.php'>iniciar sesión</a>.
        </div>";
        } else {
          echo "<div class='alert'>
          Error
        </div>";
        }
    }

    // Cerrar conexión
    $conexion->close();
}
?>
<!------------------ Formulario ------------------------->
<div class="sign-up">
    <div class="wrapper">
        <form action="sign-up.php" method = "post">
            <h1>Sign Up</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" name= "user" required>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" name="contrasena" required>
            </div>

            <button type="submit" class="btn">Sign up</button>

            <div class="register-link">
                <p>¿Ya tienes una cuenta? <a href="login.php">Ingresa</a></p>
            </div>
        </form>
    </div>
</div>

<!------------------------------------------->













<!------------------- Footer ------------------------>
<footer>
  <div class="footer-content">
    <h3>LUCID DREAM</h3>
    <p>!Visitanos en nuestras redes sociales¡</p>
    <ul class="socials">
        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="fa fa-instagram"></i></a></li>
        <li><a href="#"><i class="fa fa-youtube"></i></a></li>
        <li><a href="#"><i class="fa fa-linkedin-square"></i></a></li>
    </ul>
</div>
<div class="footer-bottom">
    <p>copyright &copy;2024 LucidDream. designed by <span>LucidDreamTeam</span></p>
</div>
</footer>
<!------------------------------------------->

</body>
</html>