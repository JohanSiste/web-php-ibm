<?php

$conexion = new mysqli("localhost", "root", "123456");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* BORRAR BASE DE DATOS */

$sql = "DROP DATABASE escuela";

if ($conexion->query($sql) === TRUE) {
    echo "Base de datos eliminada correctamente";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();

?>