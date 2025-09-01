<!-- ¿Que es un ARRAY (ARREGLO) y como se DEFINE en PHP -->

<!-- Un array en php es uin tipo especial de datos que represnta 
 los llamados mapas ordenados de datos.Un mapa es un tipo de datoos
 que asocia valores con claves, tambien llamado 'array asociativo' 
 
 Los valores alamacenamos en un array
 !!No tinen por que se del mismo tipo como 
 ocurre en otros lenguajes de programacion
 -->
 <!-- La posibilidad de utilizar como valores de un array otros arrays
  , arboles, les permite la definicion de arrays multidimensionales -->
  <!-- php soporta tanto arrays escalares (indice numerico), !!arrays
   asociativos(indice por clave)y arrays multidimensionales
   para acceder a los elementos de un array se utilizan los corchetes 
   dento de los cuales se indicara un !!índice o clave!! de localizacion -->

   <!-- Tipos de arrays 
   Escalares:Los arrays escalares son aquellos en los que para acceder a los elementos 
   utilizamos un idice que representa la posicion de valor dentro del array comenzando desde el indice 0


   Asociativos:Para acceder a los elementos del array utilizamos la clave asociada
   con elemento, donde este toma un cierto numero de parejas utilizando la sintaxis
   clave==> valor como argumentos.

   
   Multidimensionales:Un array multdimensional es aquel cuyos valores son otros arrays.
   para acceder a sus elementos se tiene que indicar los indices de cada una de  sus dimensiones,
   utilizando tantos pares de corchetes
-->
   <!-- Definir un array 
    En PHP podemos definir arrays utilizando el contructor del lenguaje 
    array() o utilizando la notacion de corchetes[] 
    Ejemplo:   
   -->
<?php
// Ejemplo de tipo array Escalares
$estudiante=array("Simon","Carlos","Jose");
// Modificamos el valor
$estudiante[0]="Pedro";
echo $estudiante[0];
// Tambein puede ser asi
$estudiantess=["Simon","Carlos","Jose",7];
$estudiantess[1]=["felipe"];
echo $estudiantess[3];
//------------------------------
// Array asociativo;
$tutor=[
    "nombre"=>"Carlos",
    "apellido"=>"Alfaro",
    "edad"=>27
];
$tutor[0]="Felipe";
echo $tutor["nombre"];
echo $tutor["edad"];

// --------------------------------------------------------
// Array  de tipo multiples dimensiones
$tutor2=[
    "nombre"=>"Simon",
    // Clave=>Valor
    "apellido"=>"Santibañez",
    "edad"=>27,
    "cursos"=>["PHP","Javascript","HTML","Python","CSS"],
    "arrayAsociativo"=>[
        "nombre"=>"Carlos",
        "apellido"=>"Alfaro",
        "edad"=>27
    ]
];

// Asi podemos acceder mediante la clave  y luego otro corchetes para acceder al otro array
// El indice
echo $tutor2["cursos"][1];
//Tambien podemos modificar su valor
$tutor2["cursos"][1]="Ruby";
echo $tutor2["cursos"][1];
// Aqui accedemos mediante su clave y luego su otra clave 
echo $tutor2["arrayAsociativo"]["nombre"];
//Si no existe una clave la crea con su respectivo valor

$tutor2["pais"]="Chile";
echo $tutor2["pais"];

// --------------------------------------------------------------------------

// Como contar los elementos de un array: count()
// Para contar los elemento que componen un array utilizamos la funcion count() indicando
// como argumento la variable de tipo array

// si deseamos contar todos los elementos de un array multidimensional tendremos que indicar la costante COUNT_RECURSIVE 
// Como segundo argumento de la funcion count().

$tutor_2=[
    "nombre"=>"Simon",
    "apellido"=>"Santibañez",
    "edad"=>27,
     "arrayAsociativo"=>[
        "nombre"=>"Carlos",
        "apellido"=>"Alfaro",
        "edad"=>27
    ]
];

echo count($tutor_2);//tiene 4 claves poreso me indica 4


// si deseamos contar todos los elementos de un array multidimensional tendremos que indicar la costante COUNT_RECURSIVE 
// Como segundo argumento de la funcion count().

echo count($tutor_2,COUNT_RECURSIVE);//dICE AHORA QUE TINEEN 7 CLAVES

// OJO OJO CON ESTO
// Las claves son las que identifican los datos, y los atributos son los valores correspondientes a esas claves.:

// "nombre", "apellido", y "edad" son claves del array asociativo.

//"Carlos", "Alfaro", y 27 son atributos o valores asignados a esas claves.
// Las claves son las que identifican los datos, y los atributos son los valores correspondientes a esas claves.


?>
