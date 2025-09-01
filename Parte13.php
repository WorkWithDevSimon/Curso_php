<!--  ESTRUCTURA CONDICIONAL SIMPLE (IF) en PHP -->

<!-- Las estructuras condicional simple if
 Permite la ejecucion fragmentos de codigo, la expresion es evaluada a su valor
 booleano. Si la expresion se evalua como TRUE, php ejectura la sentencia y si se evalua como False 
 la ignorara 
 Ejemplo: -->

<?php

#Si la condicion que le entregemos es verdadera se ecejuta 

#El code..
if (1>=0) {
    # code...
    echo "Expresion verdadera";
}

#Existe otra alternativa el cual es el siguiente
#En vez de llaves usamos dos puntos y terminamos con un endif con punto y coma (;)
#Esta se utilza mucho con codigo html con codigo php
#Ejemplo se puede ver abajo
if (9>=8):
    # code...
    echo "Expresion verdadera";
endif;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if (9>=8) :?>
        <h1>Expresion verdadera</h1>
    <?php endif; ?>

    <!-- O puede ser de la otra forma  -->
 <?php if(9>=2) {?>
    <h1>Esto es muy correcto :=</h1>


 <?php }?>



</body>
</html>
