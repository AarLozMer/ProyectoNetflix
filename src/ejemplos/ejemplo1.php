<?php
    $opcion1footer="Home";
    $opcion2footer="Ejercicio Siguiente";
    $usuario= "Aaron";
    $variable = "Hola";
    echo "<h3>Esto es un titulo</h3></br>";
    echo "<p class ='parrafo'>Esto es un ejemplo de parrafo</p>";
    echo '<p>El valor de la variable 1 es $variable</p></br>';
    echo "<p>El valor de la variable 1 es $variable</p></br>";

    print("Hola esto es un mensaje con la funcion print");
    echo "</br>";
    print("Esto es una cadena"." y esto otra cadena"." y esto es otra");

    echo "</br>";
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ejemplo2</title>
</head>
<body>
<p>Bienvenido <?php
    if (isset($usuario)) {
        echo "$usuario";
    } else {
        echo "Sin nombre";
    }
    ?></p>
<a href="principal.php">
    <?php echo "$opcion1footer" ?>

</a>
<a href="ejemplo2.php"><?=  $opcion2footer?></a>
</body>
</html>
