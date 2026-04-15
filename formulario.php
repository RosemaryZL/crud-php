<!DOCTYPE html>
<html>
<head>
    <title>CRUD Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">

    <h2>Registro de Usuarios</h2>

    <form action="crud.php" method="POST" class="formulario">

        <input type="text" name="nombre" placeholder="Nombre">

        <input type="number" name="edad" placeholder="Edad">

        <button type="submit" name="accion" value="guardar">
            Guardar
        </button>

    </form>

    <form action="crud.php" method="GET">
        <button type="submit" name="accion" value="listar">
            Ver usuarios
        </button>
    </form>

</div>

</body>
</html>