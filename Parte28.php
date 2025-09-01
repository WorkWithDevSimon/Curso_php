<!--  Como USAR el CICLO FOREACH en PHP  -->

<!-- El ciclo foreach proporciona un modo sencillo de iterar sobre arrays.
foreach funciona solo sobre arrays y emitira un error al intentar usarlo con una variable
de un tipo diferente de datos o una variable no inicializada. Existen dos sintaxis:-->
<!-- 

foreach($array as $valor){
$valor tendra en cada iteracion un valor de array
}

$foreach($array as $clave=>$valor){

$clave tendra en cada iteracion una clave del array.

$valor tendra en cada iteracion un valor del array
}

-->
<!-- Vamos a crear 2 arrays uno con valor y otro con clave y valor -->

<?php
// este array se llama array indexado o array numérico .
$laptop=["acer nito 5","window11","AMD5","SSD","RAM 24GB"];

// En este caso este es un array asociativo php
// que tiene clave y valor.
$frutas=[
    "Fresa"=>100,
    "Uva"=>200,
    "Sandia"=>300,
    "Melocotones"=>400,
    "Manzana"=>500,
];

// el as y despues la forma en que queremos utilizarlo
// es decir si queremos recorrer solamente el valor o clave y valor
// En este caso lo que vamos a recorrer es solamente los valores
// el signo de $x puede ser cualquier nombre puede ser $pc tambien.
// Ahora si queremos tener el indice del array es decir la tenmos que poner 
//clave o cualquier nombre, en este caso yo le puse $clave pero practicamente es el inidice 
// del array que enpieza en 0,1,2,3,4 etc....
foreach($laptop as $clave=> $x ){
    // Ahorra en la varaible $x donde van todos los valores lo mostramos sin problema
    echo $clave."----".$x."<br>";
}
// Ahora hacemos lo mismo para el otro array con clave valor


foreach($frutas as $clave => $valor){
    // "Fresa"=>100,
    // "Uva"=>200,
    // "Sandia"=>300,
    // "Melocotones"=>400,
    // "Manzana"=>500
    //clave y valor ojo hay
    echo "Hay ".$valor." ".$clave."<br>";
}

// Ahora un ejemplo de un array multidimencional que se utiliza bastante que se utiliza para extraer
// de una base de datos y se se alamacena en una array
$productos=[
    ["codigo"=>"A0001","descripcion"=>"Mouse"],
    ["codigo"=>"A0021","descripcion"=>"Teclado"],
    ["codigo"=>"A0003","descripcion"=>"Monitor"],
    ["codigo"=>"A0004","descripcion"=>"Impresora"]
];
// Ojo con  esto 
// Objeto: Es una instancia de una clase que puede contener propiedades (atributos) y métodos (funciones) para operar sobre esos atributos. Los objetos se crean a partir de una definición de clase.

// ojo observar 
foreach($productos as $x){
    // Entramosa l array mediante su clave
    echo $x["codigo"]."- ".$x["descripcion"]."<br>";

};
?>