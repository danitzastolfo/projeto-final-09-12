<?php
require_once "FornecedorDAO.php";

$id = $_POST['id'];

//Validação de dados

if (!$id){
    exit("Campo ID precisa ser enviado!");
}

$fornecedorDAO = new FornecedorDAO();

$fornecedorDAO -> excluirporid($id);
header("Location: index.php");
exit();
?>