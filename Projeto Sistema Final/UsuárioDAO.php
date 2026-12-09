
<?php

require_once 'conexão.php';

class UsuarioDAO {

    // Atributo da conexão
    private $conexao;

    // Construtor: realiza a conexão com o banco
    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    // Busca um usuário pelo email
    public function buscarPorEmail($email) {

        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $comando = $this->conexao->prepare($sql);

        $comando->execute([
            "email" => $email
        ]);

        return $comando->fetch(PDO::FETCH_ASSOC);
    }

}

?>
