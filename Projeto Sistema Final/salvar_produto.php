<?php
require_once "ProdutoDAO.php";

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$estoque = $_POST['estoque'];
$fornecedor_id = $_POST['fornecedor_id'];

$produtoDAO = new ProdutoDAO();

$produtoDAO->cadastrar($nome, $preco, $estoque, $descricao , $fornecedor_id);

header("Location: index.php");
exit;

?>