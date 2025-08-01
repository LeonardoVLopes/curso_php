<?php

 if(isset($_POST['ingredientes'])) {
    $ingredientes = $_POST['ingredientes'];
    echo "Você escolheu os seguintes ingredientes: " . implode(", ", $ingredientes);
 } else {
    echo "Nenhum ingrediente selecionado.";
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
            <input type="checkbox" name="ingredientes[]" value="tomate"> Tomate
        </div>
        <div>
            <input type="checkbox" name="ingredientes[]" value="alface"> Alface
        </div>
        <div>
            <input type="checkbox" name="ingredientes[]" value="cebola"> cebola
        </div>
        <div>
            <input type="checkbox" name="ingredientes[]" value="queijo"> queijo
        </div>
        <div>
            <input type="checkbox" name="ingredientes[]" value="presunto"> presunto
        </div>
    </form>
</body>
</html>