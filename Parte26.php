<!-- Como USAR el CICLO DO WHILE en PHP -->

<!-- La estructura do-while (hacer mientras) es muy similar a la estructura
 while, excepto que "la Expresion" verdadera es verificable al final de cada iteracion
 en lugar de al principio. Hay una sola sintaxis para bucles do-while-->

 <!-- EJEMPLOS
1. Diseñe un programa que imprima los números del 1 hasta el 20. (Incremento
y decremento). -->

<?php

$x=1;

do{
    echo $x."<br>";
    $x++;
    // Mientras sea esta condicion ejecuta el do el que esta arriba
}while($x<=20);



?>




<!-- 2. Diseñe un programa que imprima la tabla de multiplicar de un numero dado,
desde el factor 1 hasta el 12. (Incremento y decremento). -->

<?php

$b=1;
$num=5;

do{
    echo $num."x".$b."=".$num*$b."<br>";
    $b++;

}while($b<=12);



?>
