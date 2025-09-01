<!-- 🐘 CURSO de PHP desde CERO -FORMATEAR NUMERO o CANTIDADES de DINERO en PHP
 -->

<?php


// number_format(canitdad,decimales,sep_decimales,sep_millar)


// La función number_format() en PHP se usa para dar formato a números, como agregar comas para miles o definir cuántos decimales mostrar.

// Parámetros:
// cantidad: El número que quieres formatear.
// decimales: La cantidad de decimales que quieres mostrar.
// sep_decimales: El símbolo que se usará para separar los decimales (por ejemplo, . o ,).
// sep_millar: El símbolo que se usará para separar los miles (por ejemplo, , o .).



$numero = 1234567.8910;
echo number_format($numero, 2, ".", ",")."<br>";

// Resultado: 1,234,567.89
// 2: Muestra 2 decimales.
// ".": Usa punto como separador decimal.
// ",": Usa coma como separador de miles.
// --------------------------------------------
// Ejemplo 2

$cantidad_1=1931.81;

$cantidad_1=number_format($cantidad_1,1,".","");

echo $cantidad_1;//Esto me entrega 1931.8

?>