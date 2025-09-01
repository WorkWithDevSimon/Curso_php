<!-- ESTRUCTURA de SELECCION MULTIPLE MATCH en PHP -->

<!-- MATCH
 
La expresion match ramifica la evaluacion basada en una comprobacion 

de identidad de un valor. De forma similar a una !sentencia switch!, una expresion
match tiene una expresion de sujeto que se compara con multiples alternativas.

A diferencia de switch, la comparacion es una comprobacion de identidad (===)
En lugar de una compracion de igualdad debil (==)switch. Las expresiones match están disponibles
a partir de la version PHP 8.0.0 
OJO HAY, MUCHO OJO.
-->

<!-- Es muy similar a switch -->
<?php
$a=6;

$b=2;
$c=3;
$d=4;
$f=5;
$g=6;

$resultado=match($a){
    // Aca con esta sentencia decimos si a es === b  entonces 
    // arrojame el valor que indica la flecha es decir no se almacena ni en b,c,d
    // te arroja el resultado y ese resultado se alamacena en $resultado
    $b=>" a es igual al valor de igual b",
    $c=>" a es igual al valor de igual c",
    $d=>" a es igual al valor de igual d",
    // Ahora tambien podemos asignales dos variables es decir para que diga (o) esto se hace
    // con una coma (,)
    $f,$g=>"Esto seria algo asi a===f o g si es asi arrojame este texto",


    // Tambien podemos poner un valor por defecto si no se cumple
    // Ningun valor que este arriba es decir de las variables.

    default=>"No coincide con ninguna variable"
};

echo $resultado

?>
<!-- Otro ejemplo -->

<?php

$edad=18;

$resultado=match(true){
    $edad>=60 =>"Eres de la tercer edad", 
    $edad>=30 =>"Eres adulto", 
    $edad>=18 =>"Eres adulto joven",
    default => "Eres un niño"
};


echo $resultado;





?>