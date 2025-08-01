<?php

    // Nome do banco de dados
    $db = "daotest";
    // Endereço do servidor MySQL
    $host = "localhost";
    // Usuário do banco de dados
    $user = "root";
    // Senha do banco de dados
    $password = "";

    // Cria uma nova conexão PDO com o banco de dados MySQL
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $password);

    // Define o modo de erro do PDO para exceção
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);