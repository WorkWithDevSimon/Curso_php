<!-- Como SALIR o DETENER un CICLO en PHP [BREAK & CONTINUE]Como SALIR o DETENER un CICLO en PHP [BREAK & CONTINUE] -->


<?php
// Ejemplo1:
$x=1;

while($x<=20){
    echo $x."<br>";
    if($x==10){
        break;
    }
    $x++;
}


// Ejemplo2:


$pc=["SO","SSD","GPU","RAM","CPU"];


foreach($pc as $componentes){
    echo $componentes."<br>";
    if($componentes=="GPU"){
        break;
    }
}
 

// continue: Esta instrucción también se usa en bucles, pero en lugar de terminar el bucle, salta directamente a la siguiente iteración. Cuando se encuentra un continue, el resto del código en la iteración actual se omite y el bucle comienza de nuevo desde la siguiente iteración. Esto es útil si deseas omitir ciertos valores pero seguir procesando los demás. Por ejemplo, si estás iterando sobre un array y quieres saltarte un elemento específico, puedes usar continue para no ejecutar el código restante para esa iteración y continuar con la siguiente.
foreach ($pc as $x) {
    if ($x == "SSD") {
        continue;  // Salta a la siguiente iteración
// es decir el SSD no lo cuenta pero los otrs elementos si es decir lo que siguen en el array.

    }
    // Código que se ejecuta para los demás elementos
    echo $x."<br>";
}


// Ejempo 3 con for:
    for ($i=1;$i<=10;$i++){
        if($i<=5){
            continue;
        }
        echo $i."<br>";
    }
