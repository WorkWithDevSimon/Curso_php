<!-- FUNCIONES para FORMATEAR STRINGS a MAYUSCULAS & MINUSCULAS
Estas son funciones  predefindas en php
-->

<?php

$cade_texto="Hola Mundo";

// strtolower convierte el texto a minuscula 
echo strtolower($cade_texto);//devuevle hola mundo
// strtoupper convierte el texto a mayuscula 
echo strtoupper($cade_texto);//devuevle HOLA MUNDO


$cade_texto="mi  nombre es simon";
// ucfirst convierte la primer letra a mayuscula
echo ucfirst($cade_texto);// devuevle Mi nombre es simon

//esto convierte cada palabra del inicio a mayuscula que se encuentre en el inicio
echo ucwords($cade_texto);// devuevle Mi Nombre Es Simon.











// ---------------------------------------






?>