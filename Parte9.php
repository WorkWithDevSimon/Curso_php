<!-- ASIGNACION por REFERENCIA en PHP
-->
<!-- En PHP, la asignación por referencia es como decirle a dos nombres que se refieren al mismo objeto.
Si cambias uno, el otro también cambia porque están conectados. -->

<?php
$texto = "El Salvador";   // $texto tiene el valor "El Salvador"
$variable_1 = $texto;     // $variable_1 copia el valor de $texto ("El Salvador")
$variable_2 = &$texto;    // $variable_2 se conecta por referencia a $texto
echo $variable_2;
// --------------------------------------------------------

// El símbolo & en PHP no se usa para concatenar, sino para hacer asignación por referencia. Esto significa que dos variables apuntan al mismo valor en la memoria. Si cambias una, la otra también cambia.

$a = 10;
$b = &$a; // $b referencia a $a
$b = 20;

echo $a; // Imprime 20 porque $b y $a están conectadas
// En resumen:
// Punto (.): para concatenar cadenas.
// Ampersand (&): para asignar por referencia.

?>
