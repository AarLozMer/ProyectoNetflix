<?php
    //POST
    //$_POST[''];

    //PETICION GET
    if (isset($_GET['final'])) {
        $valorFinal = $_GET['final'];
    } else {
        $valorFinal = 10;
    }


    for ($i=0;$i<$valorFinal;$i++) {
        echo $i."</br>";
    }
?>
<a href="principal.php">Pagina principal</a>;
