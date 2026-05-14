<?php

$conexion = new mysqli("localhost", "root", "123456", "escuela");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* INSERTAR ALUMNO */

if(isset($_POST['guardar_alumno'])){

    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];

    $sql = "INSERT INTO alumnos(nombre, edad)
            VALUES('$nombre', '$edad')";

    $conexion->query($sql);
}

/* INSERTAR MATERIA */

if(isset($_POST['guardar_materia'])){

    $materia = $_POST['materia'];
    $maestro = $_POST['maestro'];

    $sql = "INSERT INTO materias(materia, maestro)
            VALUES('$materia', '$maestro')";

    $conexion->query($sql);
}

/* BORRAR ALUMNO */

if(isset($_POST['borrar'])){

    $id = $_POST['id'];

    $sql = "DELETE FROM alumnos WHERE id=$id";

    $conexion->query($sql);
}

/* BORRAR MATERIA */

if(isset($_POST['borrar_materia'])){

    $id_materia = $_POST['id_materia'];

    $sql = "DELETE FROM materias WHERE id=$id_materia";

    $conexion->query($sql);
}

?>

<h2>Agregar Alumno</h2>

<form method="POST">

Nombre:
<input type="text" name="nombre">

Edad:
<input type="number" name="edad">

<input type="submit" name="guardar_alumno" value="Guardar">

</form>

<hr>

<h2>Agregar Materia</h2>

<form method="POST">

Materia:
<input type="text" name="materia">

Maestro:
<input type="text" name="maestro">

<input type="submit" name="guardar_materia" value="Guardar">

</form>

<hr>

<h2>Alumnos Registrados</h2>

<?php

$resultado = $conexion->query("SELECT * FROM alumnos");

while($fila = $resultado->fetch_assoc()){

    echo "ID: " . $fila['id'] .
         " | Nombre: " . $fila['nombre'] .
         " | Edad: " . $fila['edad'] . "<br>";
}

?>

<hr>

<h2>Materias Registradas</h2>

<?php

$resultado = $conexion->query("SELECT * FROM materias");

while($fila = $resultado->fetch_assoc()){

    echo "ID: " . $fila['id'] .
         " | Materia: " . $fila['materia'] .
         " | Maestro: " . $fila['maestro'] . "<br>";
}

?>

<hr>

<h2>Borrar Alumno</h2>

<form method="POST">

ID del alumno:
<input type="number" name="id">

<input type="submit" name="borrar" value="Eliminar">

</form>

<hr>

<h2>Borrar Materia</h2>

<form method="POST">

ID de la materia:
<input type="number" name="id_materia">

<input type="submit" name="borrar_materia" value="Eliminar">

</form>