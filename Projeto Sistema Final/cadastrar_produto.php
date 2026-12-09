<?php
session_start();
require_once "FornecedorDAO.php";

$fornecedor = new FornecedorDAO();
$array_fornecedores = $fornecedor->listar();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar_produto.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" require><br><br>

        <label>Descrição:</label>
        <input type="text" name="descricao" required><br><br>
        
        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" require><br><br>

        <label>Estoque:</label>
        <input type="number" name="estoque" require><br><br>

        <label>Fornecedor:</label>
        <select name="fornecedor_id">
            <option value="" selected disabled>Selecione...</option>

            <?php
            foreach ($array_fornecedores as $fornecedor) {
            ?>
                <option value="<?=$fornecedor['id']?>">
                    <?=$fornecedor['nome']?>
                </option>
            <?php
            }
            ?>

        </select><br><br>

        <button type="submit">CADASTRAR</button>
    </form><br>
    <a href="index.php">Página de listagem</a>
</body>
</html>