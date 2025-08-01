<?php

    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "php_mysql";
    
    $conn = new mysqli($host, $user, $password, $database);

    if($conn->connect_error) {
        echo "erro na conexão! <br>";
        echo "Erro: " . $conn->connect_error;
    }

    $nome = "João da Silva";
    $email = "joao@example.com";

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");

    $stmt->bind_param("ss", $nome, $email);

    $stmt->execute();