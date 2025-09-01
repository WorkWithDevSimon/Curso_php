<!-- Como DEFINIR & MOSTRAR el VALOR de una VARIABLE en PHP -->
 <!-- -------------------------------------------------------------------- -->
<!-- 
Una variable es un espacio de memoria con un nombre reservado 
para almacenar un valor correspondiente a un tipo de dato (texto,numerico,booleano etc) 
 
El valor de una variable puede cambiar duarante la ejecucion del programa 

-->

<!-- En php las variables se representan con un signo de dolar
 seguido por el nombre de la variable tinee que empezar con una letra o un caracter 
 Subrayado(guion bajo), seguido de cualquier numero de letras,
 numeros y caracteres de subrayado.!!! No puede empezar con un numero ojo hay!"-->
 <!-- El nombre de la varaible es !!!Sensible a minusculas y mayusculas!!!
  Se puede usar el estandar de nomeclatura Camel Case -->
<?php
$_nombre="Carlos";
echo $_nombre;

// Ahora me va a arrojar un error al utilizar mayuscula como varaible 
// e intentar mostrar el valor con minusculas
// Este es el error que me va a mandar.
// Warning: Undefined variable $nombre in C:\laragon\www\curso_php\CuartaParte4.php on line 24

$Nombre="Carlos";
echo $nombre;
// Las variables que definimos tenmos que mostrarla exactamente como la definimos

// /////////////////////////////////////////////////////////////////////////////////////////////////////////////
// ESTANDAR DE nomenclatura 

//Es un conjunto de normas(un estandar de nomenclatura) para un lenguaje de programacion 
//que se recomienda usar como !!!!Buenas practicas!!! para facilitar la !!lectura del codigo!!
// y este sea facilmente más entendible y mantenible.

// 1. Camel Case: El nombre viene porque se asemeja a las dos jorobas de un camello
//y se puede dividir en dos tipos:

// Upper Camel Case:Cuadno la primera letra de cada una de las pabras es mayuscula.
//Tambein denominada !!!Pascal Case!!!. Ejemplo:EjemploDeNomenclatura.
// Ejemplo:
$NombreCompleto="Simón Santibañez";
echo $NombreCompleto;

//Lower Camel Case:Igual que la anterior con la excepcion de que la primera letra minuscula:
//Ejemplo:ejemploDeNomenclatura.
$nombreCompleto="Simón Santibañez";
echo $nombreCompleto;

//Upper Case:Todas las letras del identificador se encuentran en mayusculas,
//Por ejemplo: EJEMPLODENOMECLATURA. Es usado, por ejemplo, para las constantes definidas en PHP.
$EJEMPLODENOMECLATURA="Simon Santibañez";
echo $EJEMPLODENOMECLATURA;

//Snake Case:Cuando cada una de las palabras,se separa por un guin bajo(_).
//Es común en los nombres de variables y funciones de lenguajes como C, aunque 
//tambien Ruby y Python lo han adoptado.Como el Camel Case existen variedaes,
// Como todas las letras en mayusculas, denominadas SCREAMING_SNAKE_CASE, que se utulizan 
//para definir constantes.
// Ejemplo:ejemplo_de_nomeclatura

$ejemplo_de_nomeclatura="Simon Santibañez";
echo $ejemplo_de_nomeclatura;
//Varialbes predefinidas que no podemos ocupar estas son algunas existen mas..
/*
$_GET
$_POST
$_REQUEST
$_SESSION
$_COOKIE
$_FILES
$_SERVER
$_ENV
$_GLOBALS
$php_errormsg
$http_response_header
$argc
$argv
*/
// Acordemonos que las variables varian ojo hay

$nombre_completo="Simon Santibañez";
$nombre_completo="Cambie al valor de la variable";
echo $nombre_completo;

//Y por ultimo cada linea de codigo va con un ;
?>

