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

    $id = 4;

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id > ?");

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    $data = $result->fetch_all();    

    print_r($data);