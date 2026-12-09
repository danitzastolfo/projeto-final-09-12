<?php
require_once "ProdutoDAO.php";

$id = $_POST['id'];

//Validação de dados

if (!$id){
    exit("Campo ID precisa ser enviado!");
}

$produtoDAO = new ProdutoDAO();

$produtoDAO -> excluirporid($id);
header("Location: index.php");
exit();
?>