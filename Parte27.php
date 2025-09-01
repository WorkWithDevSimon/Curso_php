<!-- Ciclo For -->

<!-- La estructura repetitiva for(para) se utiliza generalmente
 cuando tenemos bien determinada la cantidad de repeticiones a realizar.
 se !diferencia! de las anteriores en que se debe incluir en la propia instruccion
 una variable de control,la cual se incrementa o decrementa de forma automatica. -->

<!-- 
for (var; condicion ;incremento |(o) decremento){
    codigo a ejecutar.....
} 

o puede ser tambien asi :
for(var;condicion;incremento|(o) decremento):

    codigo a ejecutar

    endfor;
-->
<!-- 
EJEMPLOS
1. Diseñe un programa que imprima los números del 1 hasta el 20. (Incremento
y decremento). -->
<?php

for($x=1;$x<=20;$x++){
    echo $x."<br>";
}

?>





<!-- 2. Diseñe un programa que imprima la tabla de multiplicar de un numero dado,
desde el factor 1 hasta el 12. (Incremento y decremento). -->

<?php

$numero=7;

for($x=1; $x<=12; $x++){
    echo "{$numero} X {$x} =".$numero*$x."<br>";
};


?>