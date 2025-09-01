<!--  Como INCLUIR y LLAMAR una FUNCION desde otro ARCHIVO PHP -->


<?php

include "Parte_Es_de_la32.php";//Ahora podemos utilizarlo sin  problemas 
// require "Parte_Es_de_la32.php";//Ahora igual lo podemos utilizar con requiere 
//esta informacion

echo "El promedio es:".promedio_alumno(7,3,9);

?>