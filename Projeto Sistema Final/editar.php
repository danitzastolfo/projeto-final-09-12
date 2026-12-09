<?php
require_once "ProdutoDAO.php";

$idEnviado = $_GET["id"];

$produtoDAO = new ProdutoDAO();

$informacoes = $produtoDAO -> buscarPorId($idEnviado);

if(!$informacoes){
    exit("Produto não encontrado!");
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editar <?=$informacoes["nome"]?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Editar Produto</h1>

    <form action="atualizar.php" method="POST">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome"
        value="<?=$informacoes["nome"]?>" required><br><br>

        <label for="nome">Descriçao:</label>
        <input type="text" id="descricao" name="descricao"
        value="<?=$informacoes["descricao"]?>" required><br><br>

        <label for="preco">Preço:</label>
        <input type="number" id="preco" name="preco"
        step="0.01" value="<?=$informacoes["preco"]?>" required><br><br>

        <label for="quantidade">Estoque:</label>
        <input type="number" id="estoque" name="estoque"
        value="<?=$informacoes["estoque"]?>" required>

        <input type="hidden" name="id"
        value="<?=$informacoes["id"]?>"><br><br>

        <button type="submit">ATUALIZAR</button>
    </form>

</body>
</html>