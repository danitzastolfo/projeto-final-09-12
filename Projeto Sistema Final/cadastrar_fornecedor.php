<?php
require_once "FornecedorDAO.php";
$fornecedorDAO = new FornecedorDAO();

$array_fornecedores = $fornecedorDAO->listar();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar fornecedor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar Novo Fornecedor</h1>
    <form action="salvar_fornecedor.php" method="post">
        <label>Fornecedor:</label>
        <input type="text" name="fornecedor" required><br><br>

        <label>CNPJ:</label>
        <input type="text" name="cnpj" required><br><br>

        <label>Telefone:</label>
        <input type="tel" name="telefone" required><br><br>

        <button type="submit">SALVAR</button>
    </form><br>
    <a href="index.php">Página de listagem</a>
</body>
</html>
