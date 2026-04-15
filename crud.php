<?php

$conexion = new mysqli("localhost", "root", "19801021", "bdprueba");

if ($conexion->connect_error) {
    die("Error de conexión");
}

/* =========================
   INSERTAR (CREATE)
========================= */
if (isset($_POST["accion"]) && $_POST["accion"] == "guardar") {

    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];

    $conexion->query("INSERT INTO usuarios (nombre, edad) VALUES ('$nombre', $edad)");

    echo "Usuario guardado correctamente<br>";
    echo "<a href='formulario.php'>Volver</a>";
}

/* =========================
   LISTAR (READ)
========================= */
if (isset($_GET["accion"]) && $_GET["accion"] == "listar") {

    $resultado = $conexion->query("SELECT * FROM usuarios");

    echo "<h2>Lista de usuarios</h2>";

    if ($resultado->num_rows > 0) {

        while ($fila = $resultado->fetch_assoc()) {
            echo "ID: " . $fila["id"] . " | ";
            echo "Nombre: " . $fila["nombre"] . " | ";
            echo "Edad: " . $fila["edad"];

            echo " 
            <a href='crud.php?editar=" . $fila["id"] . "'>Editar</a> | 
            <a href='crud.php?eliminar=" . $fila["id"] . "'>Eliminar</a>
            <br><br>";
        }

    } else {
        echo "No hay usuarios registrados";
    }

    echo "<br><a href='formulario.php'>Volver</a>";
}

/* =========================
   ELIMINAR (DELETE)
========================= */
if (isset($_GET["eliminar"])) {

    $id = $_GET["eliminar"];

    $conexion->query("DELETE FROM usuarios WHERE id=$id");

    echo "Usuario eliminado<br>";
    echo "<a href='crud.php?accion=listar'>Ver lista</a>";
}

/* =========================
   MOSTRAR FORMULARIO EDITAR
========================= */
if (isset($_GET["editar"])) {

    $id = $_GET["editar"];

    $resultado = $conexion->query("SELECT * FROM usuarios WHERE id=$id");
    $fila = $resultado->fetch_assoc();

    echo "
    <h2>Editar Usuario</h2>
    <form method='POST'>
        <input type='hidden' name='id' value='".$fila["id"]."'>
        Nombre: <input type='text' name='nombre' value='".$fila["nombre"]."'><br><br>
        Edad: <input type='number' name='edad' value='".$fila["edad"]."'><br><br>
        <button type='submit' name='accion' value='actualizar'>Actualizar</button>
    </form>
    ";
}

/* =========================
   ACTUALIZAR (UPDATE)
========================= */
if (isset($_POST["accion"]) && $_POST["accion"] == "actualizar") {

    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];

    $conexion->query("UPDATE usuarios SET nombre='$nombre', edad=$edad  WHERE id=$id");

    echo "Usuario actualizado correctamente<br>";
    echo "<a href='crud.php?accion=listar'>Ver lista</a>";
}

$conexion->close();

?>