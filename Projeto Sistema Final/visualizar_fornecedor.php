<?php  

require_once "FornecedorDAO.php";

$idInformado = $_GET["id"];

$fornecedorDAO = new FornecedorDAO();
 $informacoes = $fornecedorDAO->buscarPorId($idInformado);

if(!$informacoes){
    exit("Fornecedor não encontrado");
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornededor: <?=$informacoes["nome"]?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><b>Id: </b><?=$informacoes["id"]?></p>
    <p><b>Nome: </b><?=$informacoes["nome"]?></p>
    <p><b>CNPJ: </b><?=$informacoes["cnpj"]?></p>
    <p><b>Telefone: </b><?=$informacoes["telefone"]?></p>
    <a href="index.php">Voltar para a listagem de produtos</a>
</body>
</html>