<!-- Que es y como FUNCIONA el OPERADOR TERNARIO en PHP
El operador ternario puede considerarse como una instruccion if de una sola linea. se compone
de tres partes. El operator, y dos resultados. La sintaaxis es la siguiente
 -->
<!-- <operator>?<true value>:<false value> -->

<?php
// Si la condicion es vedadera se ejecuta la multimplicacion
// 10*7 y si es falso se cumple la siguiente multiplicacion 10*5;
// Ojo dentro del operador ternario no podemos ocupar echo no arroja error 
// Entonces se hace lo siguiente se puede almacenar en variable
(9>7)?$total=10*7:$total=10*5;
echo $total;#el total es 70

// O lo podemos hacer lo siguiente de otra forma:

$total=(2>7)?10*7:10*5;#el resultado que se ejecute se almacenara en la variable total
#Es decir el resultado de la condicion se almacenara dentro de estas operaciones.

echo $total;#El resultado es 50

?>