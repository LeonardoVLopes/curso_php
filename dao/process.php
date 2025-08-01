<?php

    // Inclui o arquivo de conexão com o banco de dados
    include_once 'db.php';
    // Inclui o arquivo com a classe CarDAO
    include_once 'dao_1/CarDAO.php';

    // Cria uma instância de CarDAO passando a conexão como parâmetro
    $carDao = new CarDAO($conn);

    // Recebe os dados enviados pelo formulário via método POST
    $brand = $_POST['brand'];
    $km = $_POST['km'];
    $color = $_POST['color'];

    // Cria uma nova instância de Car
    $newcar = new Car();

    // Define a marca do carro
    $newcar->setBrand($brand);
    // Define a quilometragem do carro
    $newcar->setKm($km);
    // Define a cor do carro
    $newcar->setColor($color);

    // Chama o método create para salvar o novo carro no banco de dados
    $carDao->create($newcar);

    // Redireciona para a página index.php após o cadastro
    header("Location: index.php");