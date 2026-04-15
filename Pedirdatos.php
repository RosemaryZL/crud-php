<!DOCTYPE html>
<html>
    <head>
        <title>Vamos Rose</title>
    </head>

    <body>
        <form action = "" method="POST">
            <label for="text">Nombre</label>
            <input type = "text" name = "nombre"> <br>
            <label for="number">Edad</label>
            <input type="number" name = "edad"> <br>
            <button type="submit">Enviar</button>

        </form>

        <?php
            if ($_POST){
                $nombre = $_POST["nombre"];
                $edad = $_POST["edad"];

                if(empty($nombre) || empty($edad)){
                    echo "Error no debe dejar vacios";
                }else{
                    echo "nombre: " . $nombre . "<br>";
                    echo "edad: " . $edad . "<br>";
                }

            }
        ?>
    </body>
</html>