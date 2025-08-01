<?php

    class Carro {

        public $cor;
        public $tetoSolar;
        public $velocidadeMaxima;

        function setVelocidadeMaxima($vel) {
            $this->velocidadeMaxima = $vel;
        }

        function getVelocidadeMaxima() {
            echo "A velocidade máxima do carro é: " . $this->velocidadeMaxima . " km/h";
        }
    }

    $pagani = new Carro();

    $pagani->cor = "azul";
    $pagani->tetoSolar = true;
    $pagani->setVelocidadeMaxima(350);
    $pagani->getVelocidadeMaxima();