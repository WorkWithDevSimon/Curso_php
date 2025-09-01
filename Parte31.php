<!-- Como CREAR y USAR FUNCIONES PROPIAS en PHP (con PARAMETROS) -->

<!-- 
FUNCIONES (PROPIAS)
Una función es un conjunto de instrucciones a la que podemos recurrir siempre
que queramos. Éstas pueden recibir parámetros y realizar todo tipo de tareas,
ya sean complejas o sencillas.
Un nombre de función válido comienza con una letra o guión bajo, seguido de
cualquier número de letras, números o guiones bajos. 


Ojo tambien existen funciones
predefinidas propias del lenguaje
-->
<!-- 
function nombre_de_funcion($parametros){
    codigo......
}
-->

<?php


function saludo(){
    echo "Hola, mi nombre es:Simon";
}

saludo();
saludo();
saludo();

// De la misma forma ocupamos return 
// en vez de inprimir el valor


function saludo2(){
    return "Hola mi nombre es Carlos";
}

$variaSaludo=saludo2();

echo $variaSaludo;

// Ahora le vamos a pasar un parametro 


function saludo3($nombre){
    return "Hola mi nombre es: $nombre"; 
}
echo saludo3("Tomas");

$saludo3="Felipe";
echo saludo3($saludo3);
echo saludo3($saludooo="Felipe");

// Otro ejemplo mas avanzado


function promedio_alumno($nota1,$nota2,$nota3){
    $promedio=($nota1+$nota2+$nota3)/3;
    return $promedio;
}


$promedio=promedio_alumno(7,9,6);
echo "El promedio es:".$promedio;


?>
