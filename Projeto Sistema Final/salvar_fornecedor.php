<?php
require_once "FornecedorDAO.php";

$fornecedor = $_POST["fornecedor"];
$cnpj = $_POST["cnpj"];
$telefone = $_POST["telefone"];

if(!$fornecedor || !$cnpj || !$telefone){
    exit("Dados inválidos.");
}

$fornecedorDAO = new FornecedorDAO();
$fornecedorDAO->cadastrar($fornecedor, $cnpj, $telefone);

header("Location: index.php");
exit;

?>
