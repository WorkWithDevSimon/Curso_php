<?php


var_dump($_POST['asignatura']);
// Me entrega esto:array(4) { [0]=> string(6) "Ingles" [1]=> string(10) "Matematica" [2]=> string(8) "Ciencias" [3]=> string(8) "Lenguaje" }



// Ahora como es un areglo lo puedo recorrer sin problema


foreach ($_POST['asignatura'] as $datos) {
    # code...
    echo $datos."<br>";
}

///////////////////////////////////////////////////////
//Con checkbox

$frutitas=$_POST['frutas'];


foreach ($frutitas as $x ) {
    echo $x. "<br>";
}






















?>