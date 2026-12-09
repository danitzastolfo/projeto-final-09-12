<?php
require_once 'conexão.php';

class FornecedorDAO {
    private $conexao;

    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    public function listar() {

        $sql = 'SELECT * FROM fornecedores';

        $comando = $this->conexao->query($sql);

        return $comando->fetchAll();
    }
    public function cadastrar($nome, $cnpj, $telefone) {

        $sqlInsert = "INSERT INTO fornecedores (nome, cnpj, telefone)
                      VALUES (:nome, :cnpj, :telefone)";

        $comandoInsert = $this->conexao->prepare($sqlInsert);

        $comandoInsert->execute([
            "nome" => $nome,
            "cnpj" => $cnpj,
            "telefone" => $telefone
        ]);
    }
    public function excluirporid($id){
        $sql = "DELETE FROM fornecedores 
        WHERE id = :id";

        $comando = $this -> conexao -> prepare($sql);

        $comando -> execute([
            "id" => $id 
        ]);
        
    }
    public function buscarPorId($id){
        $sql= "SELECT * FROM fornecedores WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "id" => $id
        ]);

        return $comandoId->fetch();
    }

}

?>