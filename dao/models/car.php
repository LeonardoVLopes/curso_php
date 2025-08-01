<?php

    // Classe que representa um carro
    class Car {
        // Propriedades privadas do carro
        private $id;
        private $brand;
        private $km;
        private $color;

        // Retorna o ID do carro
        public function getId() {
            return $this->id;
        }

        // Define o ID do carro
        public function setid($id) {
            $this->id = $id;
        }

        // Retorna a marca do carro
        public function getBrand() {
            return $this->brand;
        }

        // Define a marca do carro
        public function setBrand($brand) {
            $this->brand = $brand;
        }

        // Retorna a quilometragem do carro
        public function getKm() {
            return $this->km;
        }

        // Define a quilometragem do carro (converte para inteiro)
        public function setKm($km) {
            $this->km = intval($km);
        }

        // Retorna a cor do carro
        public function getColor() {
            return $this->color;
        }

        // Define a cor do carro
        public function setColor($color) {
            $this->color = $color;
        }

    }

    // Interface que define os métodos do DAO de Carro
    interface CarDAOInterface {

        // Método para criar um novo carro
        public function create(Car $car);
        // Método para buscar todos os carros
        public function findAll();
    }