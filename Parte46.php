<!-- Expresiones Regulares en PHP: Validar Formularios con preg_match()
Las expresiones regulares son patrones que se utilizan para encontrar coincidencias de texto en una cadena. Se pueden usar en PHP con la función preg_match() para validar datos como correos electrónicos, contraseñas o números de teléfono.  -->


<!-- Sintaxis de preg_match():
preg_match("/patrón/", $cadena);
/patrón/: El patrón que defines, que puede ser un conjunto de reglas para buscar coincidencias.
$cadena: El texto o dato que estás validando. -->

<!-- jemplo: Validar un correo electrónico
Supongamos que quieres validar si un correo electrónico tiene el formato correcto. Usarías una expresión regular para comprobar que el correo tiene la estructura estándar. -->


<?php
// Validar correo electrónico
$correo = "ejemplo@dominio.com";

// Expresión regular para validar el formato de un correo
$patron = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/";

// preg_match(): Verifica si el patrón se encuentra en el correo. Si hay una coincidencia, devuelve true, y si no, devuelve false.
if (preg_match($patron, $correo)) {
    echo "Correo válido";
} else {
    echo "Correo no válido";
}
?>
<!--Otro ejemplo: Validar un número de teléfono:-->


<?php
// Validar teléfono
$telefono = "123-456-7890";

// Expresión regular para validar un número de teléfono
$patron = "/^\d{3}-\d{3}-\d{4}$/";

if (preg_match($patron, $telefono)) {
    echo "Teléfono válido";
} else {
    echo "Teléfono no válido";
}
?>

<!-- Conclusión:
Las expresiones regulares en PHP con preg_match() son útiles para validar formularios y asegurarte de que los datos ingresados sigan un formato específico.
Puedes usar patrones para validar cosas como correos electrónicos, números de teléfono, contraseñas, y más. -->