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

    $id = 1;

    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");

    $nome = "João da Silva";
    $email = "joao.silva@example.com";

    $stmt->bind_param("ssi", $nome, $email, $id);

    $stmt->execute();

    if($stmt->error) {
        echo "Erro ao atualizar: " . $stmt->error;
    } 

    $stmt->close();