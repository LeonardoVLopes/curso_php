<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="cadastro.php" method="post">
        <div>
            <input type="text" name="marca" placeholder="Marca do carro">
        </div>
        <div>
            <input type="text" name="preco" placeholder="Preço do carro">
        </div>
        <div>
            <input type="checkbox" name="opcionais" value="teto solar"> Teto Solar
        </div>
        <div>
            <input type="checkbox" name="opcionais" value="ar condicionado"> Ar Condicionado
        </div>
        <div>
            <input type="checkbox" name="opcionais" value="banco de couro"> Banco de Couro
        </div>
        <div>
            <input type="submit" value="Enviar">
        </div>
        </form>
</body>
</html>