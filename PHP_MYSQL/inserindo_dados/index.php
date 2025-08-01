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

    $table = "itens";
    $nome = "João";
    $email = "joao@example.com";

    $sql = "INSERT INTO $table (nome, email) VALUES ('$nome', '$email')";

    $conn->query($sql);

    $conn->close();
