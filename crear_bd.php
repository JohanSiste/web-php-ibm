<?php

$conexion = new mysqli("localhost", "root", "123456");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* 1. CREAR BASE DE DATOS */

$sql = "CREATE DATABASE IF NOT EXISTS escuela";

if ($conexion->query($sql) === TRUE) {
    echo "Base de datos creada correctamente <br>";
} else {
    echo "Error: " . $conexion->error;
}

/* USAR LA BASE DE DATOS */

$conexion->select_db("escuela");

/* 2 Y 3. CREAR TABLAS Y CAMPOS */

$tabla1 = "CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    edad INT
)";

$tabla2 = "CREATE TABLE IF NOT EXISTS materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materia VARCHAR(100),
    maestro VARCHAR(100)
)";

if ($conexion->query($tabla1) === TRUE) {
    echo "Tabla alumnos creada <br>";
}

if ($conexion->query($tabla2) === TRUE) {
    echo "Tabla materias creada <br>";
}

$conexion->close();

?>