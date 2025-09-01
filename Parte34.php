<!-- FUNCIONES para CONTAR CARACTERES y PALABRAS de un STRINGFUNCIONES para CONTAR CARACTERES y PALABRAS de un STRING -->


<?php

$cadena_texto="Hola mundo";

$longitud=strlen($cadena_texto);
// La función strlen() en PHP cuenta la cantidad de caracteres en una cadena (incluyendo espacios). Es útil para verificar el tamaño de textos 

echo $cadena_texto."tiene".$longitud." Caracteres <br>";

$palabras=str_word_count($cadena_texto);
// La función str_word_count() cuenta las palabras de un texto.
// echo str_word_count("Hola cómo estás");
// Resultado: 3
echo $cadena_texto." tiene ".$palabras."palabras <br>"




?>