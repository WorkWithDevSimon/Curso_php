<!-- Como USAR el CICLO WHILE en PHP -->
<!-- Los cuatro bucles en PHP son el bucle while, el 
 bucle for, el bucle do-while y el bucle foreach -->

<!-- Ejemplo: -->
<!-- 1. Diseñe un programa que imprima los números del 1 hasta el 20. (Incremento
y decremento).
 -->

<?php
// Estos se llaman contadores que hace que mi ciclo while funcione correctamente
$x=1;

while($x<=20){
    // Cuando el ciclo da una vuelta se llama iteracion 
    // Eso va a suceder cuando llege a 20
    // Ojo el br es un salto de linea que se hace.
    echo $x."<br>" ;
    $x++; //O puede ser $x--;
}
?>
 <!-- 2. Diseñe un programa que imprima la tabla de multiplicar de un numero dado, -->
<!-- desde el factor 1 hasta el 12. (Incremento y decremento). -->

<?php

$x=1;

$num=7;

while($x<=12){
    echo "El resultado entre {$num} x {$x}=", $num*$x."<br>";
    $x++;
}
?>