<?php
    //POST
    //$_POST[''];

    //PETICION GET
    if (isset($_GET['final'])) {
        $valorFinal = $_GET['final'];
    } else {
        $valorFinal = 10;
    }
    $_GET['final']??10;
    for ($i=0;$i<$valorFinal;$i++) {
        echo $i."</br>";
    }
?>
<a href="principal.php">Pagina principal</a>;
<a href="ejemplo1.php">Ejercicio Anterior</a>
<a href="ejemplo3.php">Siguiente Ejercicio</a>
