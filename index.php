<?php 
/*
class animal {
    function comer () {
        echo "El animal está comiendo <br>";
    }
    function correr () {
        echo "El animal está corriendo <br>";
    }
}
$animal = new animal();
$animal->comer();


class perro extends animal{
    function ladrar () {
        echo " El animal  ladra  <br>";
    }
}

    $perro = new perro ();
    $perro ->ladrar();
    $perro -> comer ();

    class persona {
        private $Edad;
        public function setEdad($Edad_nueva){
            if ($Edad_nueva >=0){
                $this->Edad = $Edad_nueva;
            }
        }
        public function getEdad(){
            return $this->Edad;
        }
    }

        $persona = new persona();
        $persona->setedad (25);
        echo $persona->getedad();

        class lampara {
            function encender (){
                echo "prendio la luz <br>";
            }
        }
        class radio {
            function encender(){
                echo " se escucha <br>";
            }
        }

        $lampara = new lampara ();
        $radio = new radio ();
        $lampara->encender();
        $radio->encender();
        */

        class usuario {
            public $nombre;

            public function __construct($nombre_inicial){
                $this->nombre = $nombre_inicial;


            }
        }
        $usuario = new usuario ("victor");
        echo  $usuario->nombre;


    

    




