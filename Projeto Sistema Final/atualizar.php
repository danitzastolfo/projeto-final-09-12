<?php

require_once "ProdutoDAO.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$estoque = $_POST["estoque"];
$descricao = $_POST["descricao"];
$preco = $_POST["preco"];

$produtoDAO = new ProdutoDAO();

$produtoDAO->atualizarProduto($id, $nome, $preco, $estoque, $descricao);

header("Location: index.php");
exit;

?>