<!-- ESTRUCTURA de SELECCION MULTIPLE SWITCH en PHP  -->
<!-- La sentencia switch es similar a una serie de sentencias IF 
en la misma expresion.


En muchas ocasiones, es posible que se quiera comparar la misma variable(o expresion)
con muchos valores diferentes y ejecutar una parte de codigo distinta dependiendo de a que valor es
igual, para esto es exactamente la expresion switch 

switch(variable){

case valor1:
    codigo a ejecutar
break;

case valor 2:
    codigo a ejecutar
break; 

defaul:
    codigo a ejecutar

}
-->
<?php
$fruta="Fresa";

switch ($fruta) {
    // Aqui basicamente comprobamos si la variable fruta es igual a Fresa 
    // Entonces ejecutamos el codigo el case es como el signo (=).
    case 'Fresa':
        echo"Eres una fresa";
        break;

    case "Perra":
        echo "Eres una pera";
        // Si estos casos no se ejecutan o no se cumplen 
        // Lo que voy a poner aqui es un default que es basicamente como un else
    default:
        echo "No eres ni fresa ni pera";
        # code...
        break;
}
?>

<!-- Ejercicio_2 -->
<!--Se desea diseñar un programa que escriba los nombres de los días de la semana
en función del valor de una variable DIA,
Los días de la semana son 7; por consiguiente, el rango de valores de DIA será
1..7, y caso de que DIA tome un valor fuera de este rango se deberá producir un
mensaje de error advirtiendo la situación anómala.-->

<?php


$dia=1;
// Ojo switch no respeta el tipo de datos si te das cuenta
// Si por ejemplo tenemos un numero $dia =1 abajo lo comparamos con un "1" de texto
// Asi que lo que importa es la igualdad

switch($dia){
    case "1":
        echo"Lunes";
    break;    
    case "2":
        echo"Martes";
    break;    
    case "3":
        echo"Miercoles";
    break;    
    case "4":
        echo"Jueves";
    break;   
    case "5":
        echo"Viernes";
    break;   
    case "6":
        echo"Sabado";
    break;    
    case "7":
        echo"Domingo";
    break;

    default:
    echo "Introduce una valor valido";
}









?>