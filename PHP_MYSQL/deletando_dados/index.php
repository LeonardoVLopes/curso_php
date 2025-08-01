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

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE nome = ?");

    $stmt->bind_param("s", $nome);
    
    $stmt->execute();

    if($stmt->error) {
        echo "Erro ao deletar: " . $stmt->error;
    }

    $stmt->close();