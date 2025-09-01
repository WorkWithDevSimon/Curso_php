<!-- CURSO de PHP desde CERO - Como CONVERTIR un STRING en ARREGLO (ARRAY) en PHP -->

<?php


$fecha_1="2021/11/29";
$fecha_2="2021/11/29";
$numeros="Uno dos tres cuatro cincio seis siete";


// explode(delimitador,string,limitador);

// Función explode()
// Esta función toma un texto y lo divide en partes, basándose en un delimitador (algo que separa las partes). El delimitador puede ser cualquier símbolo, como una coma (,), espacio ( ), punto (.), etc.


// ¿Cómo funciona?
// Delimitador: Es el símbolo que le dice a PHP dónde cortar el texto.


// En el ejemplo, usamos la coma , como delimitador.
// Texto (String): Es el texto que quieres dividir. En el ejemplo, el texto es "manzana,pera,uva".


// Resultado: PHP dividirá ese texto en partes, basándose en el delimitador y devolverá un arreglo (lista de partes).

$array_fecha=explode("/",$fecha_1);
// Aqui el dilimitador o el que 
//divide todo esto es basicmanete y lo quita es este "/"
// Esto lo dive en 3 
// "2021 11 29";
//   0   1   2
echo $array_fecha[0];
// ----------------------------------------------------
// Ejemplo 2
$array_fecha2=explode("-",$fecha_2);
//aqui el que divide esto es basicamente 
//este de "-" este es el que divide basicamente
//y este mismo lo tenemos que sacar es decir retirar
echo $array_fecha[1];//Me entrega 11

// ----------------------------------------------------
// Ejemplo 3//  
$numeros=explode(" ",$numeros);
// aqui el delimintador son los espacios vacios
echo $numeros[1]; //Me entrega dos

// ----------------------------------------------------
// Ejemplo 4
// El limitador en explode() es un parámetro opcional que te permite especificar cuántas partes quieres que se devuelvan. Si lo usas, PHP solo dividirá el texto en el número máximo de partes que indiques.

// $frutas = "manzana,pera,uva,plátano";
// $resultado = explode(",", $frutas, 3);  // Limita el resultado a 3 partes
// echo ($resultado);
// // Array
// (
//     [0] => manzana
//     [1] => pera
//     [2] => uva,plátano
// )


?>