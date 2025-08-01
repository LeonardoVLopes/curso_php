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

    $id = 6;

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    $item = $result->fetch_row();

    print_r($item);

    $stmt->close();