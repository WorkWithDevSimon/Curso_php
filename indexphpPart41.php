

<?php

// $_POST['nombre'] es una forma de acceder a los datos enviados desde un formulario mediante el método POST en PHP.

// En tu ejemplo:
// El formulario tiene un campo de entrada con el atributo name="nombre".
// Cuando el formulario se envía, el valor que el usuario escribió en el campo nombre se envía al servidor.
// En el servidor, PHP utiliza $_POST['nombre'] para capturar ese valor y trabajar con él.
// Por ejemplo, si el usuario escribe "Juan" en el campo, al enviar el formulario, puedes usar $_POST['nombre'] para obtener el valor "Juan".

$nombre=$_POST['nombre'];//Lo almacenmaos en un variable llamado nombre
echo $nombre;
// Ahora realizamos lo mismo con los demas campos

$asignatura=$_POST['asignatura'];
$frutas=$_POST['frutas'];

echo $nombre." - ". $asignatura ." - ". $frutas;
//---------------------------------------------------


//Ahora vamos a ver el metodo GET
//Que funciona igual que es post podemos capturar los datos
$nombre=$_GET['nombre'];//Lo almacenmaos en un variable llamado nombre
echo $nombre;
// Ahora realizamos lo mismo con los demas campos
$asignatura=$_GET['asignatura'];
$frutas=$_GET['frutas'];

echo $nombre." - ". $asignatura ." - ". $frutas;

//---------------------------------------------------
//Cual es la diferencia entre estos 2 metodos

//La diferencia está en cómo envían los datos:

// $_POST: Captura datos enviados en el cuerpo de la solicitud (ocultos en la URL).
// $_GET: Captura datos enviados en la URL como parámetros visibles

//Basicmanete esta en la url la difencia uno 
//muestra todos los datos en la url que ingrese en 
//el formulario ese es el get Mientras que POST
//Lo que realiza basicamente es ocultar estos datos



?>