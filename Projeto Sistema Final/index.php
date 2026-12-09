<?php
session_start();
require_once "ProdutoDAO.php";
require_once "FornecedorDAO.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

$produto = new ProdutoDAO();
$informacoesProdutos = $produto->listarProdutoFornecedor();
$fornecedores = new FornecedorDAO();
$informacoesFornecedores = $fornecedores->listar();


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>informações</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Olá, <?= htmlspecialchars($_SESSION["nome"]) ?>!</h1>

    <hr>

    <h1>Produtos Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>ID do Fornecedor</th>
                <th>Fornecedor</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>

        <tbody>

            <?php
            foreach ($informacoesProdutos as $produto) {
            ?>

                <tr>
                    <td><?= $produto['produto_id'] ?></td>
                    <td><?= htmlspecialchars($produto['nome_produto']) ?></td>
                    <td><?= $produto['descricao']?></td>
                    <td><?= $produto['preco'] ?></td>
                    <td><?= $produto['estoque'] ?></td>
                    <td><?= $produto['fornecedor_id'] ?></td>
                    <td><?= $produto['nome_fornecedor'] ?></td>

                    <td>
                        <a class="botoes" href="editar.php?id=<?= $produto['produto_id'] ?>">
                            Editar
                        </a>
                    </td>

                    <td>
                        <form action="excluir.php" method="post">
                            <input type="hidden"
                                   value="<?= $produto['produto_id'] ?>"
                                   name="id">

                            <button type="submit">EXCLUIR</button>
                        </form>
                    </td>

                </tr>

            <?php
            }
            ?>

        </tbody>
    </table>

    <h1>Fornecedores Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID do Fornecedor</th>
                <th>Fornecedor</th>
                <th>Visualizar</th>
                <th>Excluir</th>
            </tr>
        </thead>

        <tbody>

            <?php
            foreach ($informacoesFornecedores as $fornecedores) {
            ?>

                <tr>
                    <td><?= $fornecedores['id'] ?></td>
                    <td><?= $fornecedores['nome'] ?></td>
                    <td><a class="botoes" href="visualizar_fornecedor.php?id=<?=$fornecedores["id"]?>">Visualizar</a></td>
                    <td>
                        <form action="excluir_fornecedor.php" method="post">
                            <input type="hidden"
                                   value="<?= $fornecedores['id'] ?>"
                                   name="id">

                            <button type="submit">EXCLUIR</button>
                        </form>
                    </td>

                </tr>

            <?php
            }
            ?>

        </tbody>
    </table>
    <br>
    <a href="cadastrar_produto.php">Cadastrar produto</a>

    <br><br>

    <a href="cadastrar_fornecedor.php">Cadastrar fornecedor</a>

    <br><br>
</body>
</html>

