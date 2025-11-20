<?php
function conectar() {
    $conexion = new mysqli("localhost", "root", "", "proyecto");
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }
    return $conexion;
}
?>