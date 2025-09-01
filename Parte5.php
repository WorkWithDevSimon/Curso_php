<!-- Que es y como DECLARAR una CONSTANTE en PHP -->



<!-- que es una constante es un valor que !!no puede ser alterado/modificado !!
durante la ejecucion de un programa, unicamente puede ser leido 

Una constante corresponde a una longitud fija de un area reservada en la memoria principal
del ordenandor, donde el programa almacena valores fijos.

EJEMPLO:
dni YA que no se puede modificar
-->

<!-- Reglas para definir una constante PHP

1) El nombre de una constante sigue las mismas reglas que 
cualquier variable de PHP. Un nombre de constante valido
empieza por una letra o guion bajo, seguido por cualquier numero 
de letras, numeros o guines bajos.

2)Por defecto una constante distingue mayusculas y minusculas.

3) Por convencion, los identificadores de constantes siempre se declaran en mayusculas.

-->

<?php
// Sintaxis antigua CON define;
// nombreDeVariable:Valor;
define("NOMBRE","Simon");
echo NOMBRE;

// Esta es la sintaxis nueva 

const _NOMBRE="Simon";
echo _NOMBRE;
// Variables de constantes predefinidas que no podemos ocupar

// __LINE__
// __FILE__
// __DIR__
// __FUNCTION__
// __CLASS__
// __TRAIT__
// __METHOD__
// __NAMESPACE__
// __ClassName:class__
// Tabien podemos crear lo que son array y asingarselo a una constante esto enpezo
// DE la version 7 versiones anteriores no se puede 
//Ejemplo:
define("ALUMNOS",array("Simon","Jose","Juan"));

echo ALUMNOS[2];






?>