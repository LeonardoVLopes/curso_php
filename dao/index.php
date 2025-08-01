<?php
    // Inclui o arquivo de conexão com o banco de dados
    include_once 'db.php';
    include_once 'dao_1/CarDAO.php';

    $carDao = new CarDAO($conn);

    $cars = $carDao->findAll();

?>

<!-- Título do formulário -->
<h1>Insira um carro:</h1>

<!-- Formulário para cadastro de carro -->
<form action="process.php" method="post">
    <div>
        <!-- Campo para inserir a marca do carro -->
        <label for="brand">Marca:</label>
        <input type="text" id="brand" name="brand" required>
    </div>
    <div>
        <!-- Campo para inserir a quilometragem do carro -->
        <label for="km">Quilometragem:</label>
        <input type="number" id="km" name="km" required>
    </div>
    <div>
        <!-- Campo para inserir a cor do carro -->
        <label for="color">Cor do carro:</label>
        <input type="text" id="color" name="color" required>
    </div>

    <!-- Botão para enviar o formulário -->
    <input type="submit" value="Cadastrar">
</form>
<ul>
    <?php foreach($cars as $car): ?>
        <li><?= $car->getBrand() ?> - <?= $car->getKm() ?> - <?= $car->getColor() ?></li>
    <?php endforeach; ?>
</ul>