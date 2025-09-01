<!-- https://www.youtube.com/watch?v=1hEFz-nopag&list=PLH_tVOsiVGzmnl7ImSmhIw5qb9Sy5KJRE&index=111 -->
<!-- Parte de Poo -->


<?php


class  Saiyajin_Prueba{

    public string $nombre="Goku";
    public int $nivel_pelea=1000;


    public function Saludar(){
        return "Hola soy".$this->nombre;
    }

    public function NivelDePelea(){
        return $this->nombre."Tiene un nivel de pelea".$this->nivel_pelea;
    }
}



$goku=new Saiyajin_Prueba();

echo  $goku->Saludar();

?>







