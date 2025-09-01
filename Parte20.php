<!-- EJEMPLOS ESTRUCTURA CONDICIONAL MULTIPLE (IF-ELSEIF) en PHP-->

<!-- 
EJERCICIOS (IF - ELSEIF)

1- Se desea diseñar un programa que escriba los nombres de los días de la
semana en función del valor de una variable DIA.
2 - En una fábrica de computadoras se planea ofrecer a los clientes un
descuento que dependerá del número de computadoras que compre. Si las
computadoras son menos de cinco se les dará un 10% de descuento sobre el
total de la compra; si el número de computadoras es mayor o igual a cinco pero
menos de diez se le otorga un 20% de descuento; y si son 10 o más se les da un
40% de descuento. El precio de cada computadora es de $700.
 
-->

<?php

$cantidad=7;


$total=$cantidad*700;

if($cantidad<5){
    $total=$total-($total*0.10);
}elseif($cantidad>=5 && $cantidad<10){
    $total=$total-($total*0.20);
}elseif($cantidad>=10){
    $total=$total-($total*0.40);
}
echo "El total a pagar es $".$total;


?>