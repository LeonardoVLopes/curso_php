<?php

 $usuario = [
    'nome' => 'João',
    'idade' => 30,
    'profissao' => 'programdor',
 ];

 if($usuario) {
    $nome = $usuario['nome'];
    $idade = $usuario['idade'];
    $profissao = $usuario['profissão'];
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
    <form action="">
        <div>
            <input type="text" name="nome" placeholder="digite seu Nome" value="<?= $nome ?>">        
        </div>
        <div>
            <input type="text" name="idade" placeholder="digite sua Idade" value="<?= $idade ?>">
        </div>
        <div>
            <input type="text" name="profissao" placeholder="digite sua Profissão" value="<?= $profissao ?>">
        </div>
        <div>
            <input type="submit" value="Enviar">
        </div>
    </form>

</body>
</html>