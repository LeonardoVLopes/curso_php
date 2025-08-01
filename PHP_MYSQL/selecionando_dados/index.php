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

    $sql = "SELECT * FROM usuarios";

    $result = $conn->query($sql);

    // um resultado
    $itens = $result->fetch_assoc();

    // vários resultados
    $itens = $result->fetch_all();

    print_r($itens);
    