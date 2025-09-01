<!-- EJERCICIOS (IF - ELSE)
1 - Calcular el total que una persona debe pagar en una llantera, el precio de cada
llanta es de $800 si se compran menos de 5 llantas y de $700 si se compran 5 o
mas.

2- Determinar si un alumno aprueba o reprueba un curso, sabiendo que aprobara
si su promedio de tres calificaciones es mayor o igual a 7.0; reprueba en caso
contrario -->

<!-- Ejercicio 1: -->
<?php
$cantidad=4;

if ($cantidad<5) {
    # code...
    $total=$cantidad*800;
    
}else {
    # code...
    $total=$cantidad*700;
}
echo "El total a pagar es de $: {$total}";

#De la otra forma seria


if ($cantidad<5):
    $total=$cantidad*800;
else:
    $total=$cantidad*800;    
    
endif;
echo "El total a pagar es de $: {$total}";
?>

<!-- Ejercico 2: -->
<?php

$calificacion_1=6;
$calificacion_2=5;
$calificacion_3=4;

$promedio=($calificacion_1+$calificacion_2+$calificacion_3)/3;

if ($promedio>=7) {
    echo "El estudiante a aprobado con calificacion:".$promedio;
} else {
    echo "El estudiante a aprobado con calificacion:".$promedio;
}
?>
