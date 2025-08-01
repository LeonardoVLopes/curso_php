<?php

    class Pessoa {

        function falar() {
            echo "ola, eu sou um objeto";
        }

        function soma($a, $b) {
            return $a + $b;
        }
    }

    $matheus = new Pessoa();

    $matheus->falar();

    $joao = new Pessoa();

    $joao->falar();

    $matheus->soma(10, 20);
    $joao->soma(5, 10);

    