<?php

$server = "localhost";
$user = "root";
$pass = "";
$db = "lucid_dream";

$conexion = new mysqli($server, $user, $pass, $db);

if ($conexion->connect_errno) {
    die("Conexión Fallida" . $conexion->connect_errno);
}


?>