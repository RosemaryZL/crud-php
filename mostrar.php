<!DOCTYPE html>
<html>
    <head>
        <title>VamosRose</title>
    </head>

    <body>
        <h2>Usuarios Registrados</h2>

        <?php

            //conexion
            $conexion = new mysqli("localhost", "root", "19801021", "bdprueba");

            if($conexion->connect_error){
                die("Error de conexion") ;
            }

            //consulta select
            $sql = "SELECT * FROM usuarios";
            $resultado = $conexion->query($sql);

            //verificar si hay datos
            if($resultado->num_rows > 0){

                //recorrer resultados
                while($fila = $resultado->fetch_assoc()){
                    echo "ID: " . $fila["id"] . "<br>";
                    echo "Nombre: " . $fila["nombre"] . "<br";
                    echo "Edad: " . $fila["edad"] . "<br>";
                    echo "----";
                }
            }
            else {
                echo "No hay usuarios registrados";
            }

            $conexion->close();
        ?>
    </body>
</html>