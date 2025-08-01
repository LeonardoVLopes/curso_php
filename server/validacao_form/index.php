<?php

    $validacoes = [];

    if ($_POST['nome'] === '') {
        $validacoes[] = 'O campo nome é obrigatório.';
    }

    if ($_POST['email'] === '') {
        $validacoes[] = 'O campo email é obrigatório.';
    } 

    if ($_POST['senha'] != $_POST['confirmar_senha']) {
        $validacoes[] = 'As senhas devem ser iguais!';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <div>
            <input type="text" name="nome" placeholder="Digite seu Nome">
        </div>
        <div>
            <input type="email" name="email" placeholder="Digite seu Email">
        </div>
        <div>
            <input type="password" name="senha" placeholder="Digite sua Senha">
        </div>
        <div>
            <input type="password" name="confirmar_senha" placeholder="Confirme sua Senha">
        </div>
        <div>
            <input type="submit" value="Enviar">
        </div>
    </form>
</body>
</html>