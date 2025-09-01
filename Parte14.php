<!-- EJEMPLOS de ESTRUCTURA CONDICIONAL SIMPLE (IF) -->
<!-- 
EJERCICIOS (IF)
1 - Realizar un programa en donde se pide la edad del usuario; si es
mayor de edad debe aparecer un mensaje indicándolo.

2 - En un almacén se hace un 20% de descuento a los clientes cuya
compra supere los $100 ¿Cuál será la cantidad que pagara una
persona por su compra?
-->

<?php
$edad=20;
if ($edad>=18) {
    # code...
    echo "Eres mayo de edad";
}

?>

<?php

$total=120;

if ($total>=100) {
    # code...
    $total=$total-($total*0.20);
    #Esto es lo que vamos a realizar
    # 120-(120*0.20)
    # 120-24
    # 96--->Restultado final
}

echo "El total a pagar es de:$ {$total}";
#Ojo con el espacio de la interpolacion la que va con llaves {} tiene que tener un espacio no estar pegado con el otro texto

?>