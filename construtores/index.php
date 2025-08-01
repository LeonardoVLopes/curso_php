<?php

    class Car {

        public $portas;
        public $cor;
        public $marca;

        function __construct($portas, $cor, $marca) {
            $this->portas = $portas;
            $this->cor = $cor;
            $this->marca = $marca;
        }
    }

$ferari = new Car(2, "vermelho", "Ferrari");

echo "O carro é um $ferari->marca de cor $ferari->cor e possui $ferari->portas portas.";
echo "<br>";

$lamborghini = new Car(2, "amarelo", "Lamborghini");
echo "O carro é um $lamborghini->marca de cor $lamborghini->cor e possui $lamborghini->portas portas."; 