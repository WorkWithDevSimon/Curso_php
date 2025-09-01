<!-- OPERADORES ARITMETICOS (MATEMATICOS) en PHP -->
<!-- Para la suma se utiliza el simbolo de (+) -->
<!-- Para la resta se utiliza el simbolo de (-) -->
<!-- Para la division se utiliza el simbolo de (/) -->
<!-- Para Resto de (modulo o residuo) (%) -->
<!-- Para la Multiplicacion (*) -->
<!-- Para Exponenciacion (**) -->


<!-- Orden de operacion a resolver -->
<!-- 1) operador= () comentario=Se ejecuta primero-->
<!-- 2) operador= ** comentario=Despues de () -->
<!-- 3) operador= *,/ comentario=Despues de los anteriores-->
<!-- 4) operador= +,- comentario=Despues de los anteriores-->
<!-- 4) operador= % comentario=Despues de los anteriores-->
<!--Cuando dos operadores tienen el mismo nivel de prioridad, 
dentro de una expresion se evalúan de izquierda a derecha  -->

<?php

$numer_1=10;
$numer_2=3;

// Suma
$resultado_Suma=$numer_1+$numer_2+10;
echo $resultado_Suma;

 // Resta
$resultado_Resta=$numer_1-$numer_2;
echo $resultado_Resta;

// Division
$resultado_Divicion=$numer_1/$numer_2;
echo $resultado_Divicion;

 // Multiplicacion
$resultado_Multiplicacion=$numer_1*$numer_2;
echo $resultado_Multiplicacion;

// elevado a 
$resultado_elevado_a=$numer_1**$numer_2;
echo $resultado_elevado_a;

// Resto o residuo lo que sobra de la divicion ojo el residuo no vien en decimales ojo hay
$resultado_Resto_Residuo=$numer_1%$numer_2;
echo $resultado_Resto_Residuo;

 


#Y por ultimo el aprtado de concatenar:
// Concatenar y asignar
$a="Texto de prueba";
$a.=2;
echo $a

// Al final me sale este texo "Texto de prueba 2" se concateno con el numero 2


?>