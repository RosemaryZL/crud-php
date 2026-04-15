<!DOCTYPE html>
<html>
    <head>
        <title>ValidarUser</title>
    </head>
    <body>
        <form action = "" method="post">
            Nombre: <input type = "text" name = "nombre"><br><br>
            Edad: <input type = "number" name = "edad" ><br><br>
            <button type="submit">Enviar</button>
        </form>

        <?php

            if($_POST){
                $nombre = $_POST["nombre"];
                $edad = $_POST["edad"];

                if(empty($nombre)){
                    echo "El nombre es obligatorio"."<br>";
                }
                if(empty($edad)){
                    echo "La edad es obligatoria"."<br>";
                }
                if (!empty($nombre) && !empty($edad)){
                    echo "Nombre: " . $nombre . "<br>";
                    echo "Edad: " . $edad . "<br>";
                }
            }

        ?>
    </body>
</html>