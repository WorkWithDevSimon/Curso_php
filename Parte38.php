<!--  CURSO de PHP desde CERO - Como OBTENER la HORA y FECHA ACTUAL en PHP -->


<?php


date_default_timezone_set("America/Chile");
// date_default_timezone_set("America/Chile");
// Configura la zona horaria para que las funciones de fecha y hora usen la hora de Chile.


echo date("d");//dia;
// Muestra el día del mes en formato numérico (ejemplo: 24 si hoy es 24 de diciembre).


echo date("l");
// Muestra el día de la semana completo en texto (ejemplo: Sunday para domingo).

echo date("Y"); //me devuelve el año po Yeard

echo date("Y-m-d"); //me devuelve el año tambien el mes y tambien el dia
//Tambien funciona de la siguiente forma 

echo date("Y/m/d"); //me devuelve el año tambien el mes y tambien el dia
//Ahora podemos ver la hora 
echo date("h:i a");
// date("h:i a")
// h: Muestra la hora en formato de 12 horas (01 a 12).
// i: Muestra los minutos (00 a 59).
// a: Muestra "am" o "pm" según sea mañana o tarde.


//------------------------------------------------
//------------------------------------------------
//------------------------------------------------

// Ahora vamos a obtener la fecha completa.
$fecha_completa=date("d-m-Y h:i: a");
echo $fecha_completa;

//Otra foram es la siguiente 

$fecha_completa=date("1 d F Y H:i A");
// Detalles del formato:
// l: Día de la semana completo (ejemplo: Monday).
// d: Día del mes con dos dígitos (ejemplo: 24).
// F: Nombre completo del mes (ejemplo: December).
// Y: Año completo en 4 dígitos (ejemplo: 2024).
// H: Hora en formato de 24 horas (ejemplo: 15 para las 3 PM).
// i: Minutos con dos dígitos (ejemplo: 05).
// A: AM o PM en mayúsculas.

echo $fecha_completa;
?>