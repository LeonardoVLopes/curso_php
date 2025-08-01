<?php

    class Humano {

        public const OLHOS = 2;
        public const BRAÇOS = 2;
        public const PERNAS = 2;

        function mostrarConstantes() {
            echo self::OLHOS . "<br>";
        }
    }

    $matheus = new Humano();

    echo $matheus::OLHOS . "<br>";

    $matheus->mostrarConstantes();