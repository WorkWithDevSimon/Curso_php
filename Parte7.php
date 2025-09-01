<!--  CONCATENACION e INTERPOLACION de VARIABLES en PHP -->


<?php

$nombre="Carlos";
$pais=" Chile";
$numero=7;





// El punto (.) es para concatenar puedo concatenar varios
$resultado=$nombre.$pais.$numero;
echo $resultado;

// Ahora si queremos unirlo es con 2 puntos como se ve abajo
echo "Mi nombre es:".$nombre." mi pais de residencia es:".$pais;


#Ahora vamos a ser la interpolacion que es mas facil porque va ser interpolacion de varaibles ojo
#SIempre deve ir en comillas dobles no simple eso es una regla porque o si no no se podra
// Tambien se puede con llaves 
#primera forma
echo "Mi nombre es:$nombre mi pais de residencia es:$pais";
#segundo forma con llaves pero asepto la primer forma para mi es mejor:
    echo "Mi nombre es: {$nombre} mi pais de residencia es:{$pais}";
?>