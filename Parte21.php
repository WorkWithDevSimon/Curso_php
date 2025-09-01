<!-- ESTRUCTURAS CONDICIONALES ANIDADAS en PHP -->
<!-- Basicamente son condiciones dentro de otra condicion -->
<!-- 
Pida a un usuario la edad y el genero, para que la computadora le indique si ya
puede jubilarse. Tome en cuenta que un hombre se puede jubilar cuando tenga
60 años o mas, en cambio una mujer mayor se jubilara si tiene mas de 54 años.
-->
<?php
$edad=60;
$genero="M";


if($genero=="M"){
    if($edad>=60){
    echo "Puede jubilarse";
    }else{
        echo "No puede jubilarse";

    }

}elseif($genero=="F"){
    if($edad>54){
        echo "Puede jubilarse";
        }else{
            echo "No puede jubilarse";
    
        }
    

}else{

echo "Coloque una opcion valida";
}




?>
