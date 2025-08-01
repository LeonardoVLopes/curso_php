<?php

    class Passenger {

        public $name;
        public $age;
        public $seatNumber;

        function __construct($name, $age, $seatNumber) {
            $this->name = $name;
            $this->age = $age;
            $this->seatNumber = $seatNumber;
        }

        public function getName() {
            return $this->name;
        }

        public function getAge() {
            return $this->age;
        }

        public function getSeatNumber() {
            return $this->seatNumber;
        }

        public function setSeatNumber($seatNumber) {
            $this->seatNumber = $seatNumber;
        }

    }

$passenger1 = new Passenger("Carlos", 30, "12A");

echo "Passageiro 1: " . $passenger1->getName() . ", Idade: " . $passenger1->getAge() . ", Assento: " . $passenger1->getSeatNumber();
echo "<br>";

$passenger1->setSeatNumber("14B");
echo "Novo assento do Passageiro 1: " . $passenger1->getSeatNumber();