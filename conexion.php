<?php
$conexion = new mysqli("localhost","usuario_host","password_host","comunidad_db");

if($conexion->connect_error){
    die("Error de conexión: " . $conexion->connect_error);
}
?>