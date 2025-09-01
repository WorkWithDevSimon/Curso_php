 <!-- https://www.youtube.com/watch?v=h_PeqgLZJsI&list=PLH_tVOsiVGzmnl7ImSmhIw5qb9Sy5KJRE&index=112 -->
 <!-- Parte de Poo Contructor -->


 <?php


    class  Saiyajin
    {
        public string $nombre;
        public int $nivel_pelea;
        public function __construct($nombre, $nivel_pelea)
        {
            $this->nombre = $nombre;
            $this->nivel_pelea = $nivel_pelea;
        }

        public function Saludar()
        {
            return "Hola soy" . $this->nombre;
        }

        public function NivelDePelea()
        {
            return $this->nombre . "Tiene un nivel de pelea" . $this->nivel_pelea;
        }
    }
    $goku = new Saiyajin("Goku", 1000);
    echo  $goku->Saludar();


    $vegeta = new Saiyajin("Vegeta", 1000);
    echo  $vegeta->NivelDePelea();

    ?>


 <?php

    echo  "<br><br>"


    ?>


 <!-- Otra forma de contructor llamada CONSTRUCTOR PROPERTY PROMOTION -->
 <?php


    class  Saiyajin2
    {

        public function __construct(public string $nombre, public int $nivel_pelea) {}

        public function Saludar()
        {
            return "Hola soy" . $this->nombre;
        }

        public function NivelDePelea()
        {
            return $this->nombre . "Tiene un nivel de pelea" . $this->nivel_pelea;
        }
    }



    $goku = new Saiyajin2( nombre:"Goku", nivel_pelea:1000);
    echo  $goku->Saludar();


    $vegeta = new Saiyajin2("Vegeta", 1000);
    echo  $vegeta->NivelDePelea();




    ?>