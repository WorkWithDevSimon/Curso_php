<!-- INCLUIR ARCHIVO PHP en PHP con REQUIRE e INCLUDE (DIFERENCIAS) -->


<!-- 
INCLUDE & REQUIRE
Ambas funciones sirven para añadir otros ficheros a nuestros scripts en PHP.

include: inserta en nuestro script un código procedente de otro archivo, si no
existe dicho archivo o si contiene algún tipo de error nos mostrará un 'warning'
por pantalla y el script seguirá ejecutándose.

require: hace la misma operación que include, pero en caso de no existir el
archivo o error en el mismo mostrará un 'fatal error' y el script no se sigue
ejecutando.

INCLUDE, INCLUDE_ONCE, REQUIRE & REQUIRE_ONCE
include("ruta_archivo.php");
include "ruta_archivo.php";
include_once("ruta_archivo.php");
include_once "ruta_archivo.php";
require("ruta_archivo.php");
require "ruta_archivo.php";
require_once("ruta_archivo.php*);
require_once "ruta_archivo.php";

-->
<?php
// include () o ""
include "Parte29.php";//Aqui basicamente traemos todos los datos del otro archivo en esta linea
// Ahora por ejemplo si tenemos la siguiente parte de la 
//
include "Parte28x.php";//con include no va a rojar un warrning pero si la otra 
//linea pongo vien la sintaxis entonces no me arrja error
include "Parte28.php";//En esta linea se trae los datos correctamente aunque tenga un error arriba

// Ahora con required no sucde eso con este me arroja un error en la linea 
//y no continua 
// require "Parte28x.php"; 
// require "Parte28.php"; 

// Ahora con requre_once esto basicamente que se ejectute solamente una vez
//que existe es decir si existe dos veces lo mismo php va a decir que ya existe y no lo
//va ejecutar lo mismo errores si hay una sintaxis mala con el require_once no se ejecuta
//a diferencia con el include.
require_once "Parte28.php"; 
require_once "Parte28.php"; 

//estas funciones nos sirve de mucho 
include_once "Parte28.php"; 
include_once "Parte28.php"; 
// require_once: Garantiza que el archivo especificado se incluya solo una vez durante la ejecución del script. Si ya fue incluido, no lo vuelve a cargar. Si el archivo no se encuentra, genera un error fatal y detiene la ejecución.

// include_once: Funciona igual que require_once, pero si el archivo no se encuentra, genera un error de advertencia (warning) y el script continúa ejecutándose.

// Qué ocasiona:
// Evitan duplicidad: Si usas varias veces require o include sin _once, el archivo se incluirá tantas veces como lo llames, lo que puede causar errores como la redefinición de funciones o clases.

// Con _once, garantizas que el archivo se carga solo una vez, incluso si el código lo llama varias veces.
 
?>

<!-- ------------------------------------------------------------------------------>
<!-- Ahora vamos a ser algo diferente -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- Asi funcionaria de facil asi no estamos repitiendo el navedor varias veces y solamente lo 
 hacemos solo una vez  -->
<?php include_once "Parte_Es_de_la30.php";?>

 
<h1>Pagina principal</h1>

<footer>
    pie de pagina
</footer>
</body>
</html>

