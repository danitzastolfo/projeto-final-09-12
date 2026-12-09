<?php
require_once 'conexão.php';

class ProdutoDAO{
    private $conexao;

    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    public function listar(){
        $sql = "SELECT * FROM produtos";

        //Chamando um método da classe PDO
        $comando = $this->conexao->query($sql);

        // Retorna a listagem completa em formato de array
        return $comando->fetchAll();
    }

    public function listarProdutoFornecedor(){
        $sql = "SELECT *, f.nome as 'nome_fornecedor', p.nome as 'nome_produto', f.id as 'fornecedor_id', p.id as 'produto_id' FROM produtos as p
        INNER JOIN fornecedores as f ON f.id = p.fornecedor_id";

        //Chamando um método da classe PDO
        $comando = $this->conexao->query($sql);

        // Retorna a listagem completa em formato de array
        return $comando->fetchAll();
    }

    // Método de cadastro no banco de dados
    public function cadastrar($nome, $preco, $estoque, $descricao , $fornecedor_id){
        // Cria o comando insert no banco
        $sqlInsert = "INSERT INTO produtos (nome, descricao, preco, estoque, fornecedor_id) 
        VALUES (:nome, :descricao, :preco, :estoque, :fornecedor_id)";

        // Prepara a execução do comando SQL
        $comandoInsert = $this->conexao->prepare($sqlInsert);

        // Executa o comando passando os valores
        $comandoInsert->execute([
            "nome" => $nome,
            "descricao" => $descricao,
            "preco" => $preco,
            "estoque" => $estoque,
            "fornecedor_id" => $fornecedor_id
        ]);
    }

    // Mètodo para listar um item pelo id
    public function buscarPorId($id){
        $sql= "SELECT * FROM produtos WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "id" => $id
        ]);

        return $comandoId->fetch();
    }

    //Método de atualizar produto

    public function atualizarProduto($id, $nome, $preco, $estoque, $descricao){
        $sql = "UPDATE produtos 
        SET nome = :nome, preco = :preco, estoque = :estoque, descricao = :descricao
        WHERE id = :id";

        $comando = $this -> conexao -> prepare($sql);

        $comando -> execute([
            "nome" => $nome,
            "preco" => $preco,
            "estoque" => (int) $estoque,
            "descricao" => $descricao,
            "id" => $id
        ]);
    }

    //Método de excluir produto

    public function excluirporid($id){
        $sql = "DELETE FROM produtos 
        WHERE id = :id";

        $comando = $this -> conexao -> prepare($sql);

        $comando -> execute([
            "id" => $id 
        ]);
        
    }
}

?>