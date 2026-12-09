<?php
class Conexao{
    // IP DO BANCO DE DADOS
    private string $servidor = 'localhost';
    // NOME DA DATABASE
    private string $banco = 'sistema_estoque';
    // METODO PARA USUÁRIO FAZER LOGIN
    private string $usuario = 'root';
    // SENHA PARA FAZER LOGIN NO BANCO
    private string $senha = '';
   
   
    // MÉTODO DE CONXÃO
    public function conectar(){
        // CONFUGURAÇÃO PADRÃO FDE BANCO MYSQL/ MARIADB
        $dns = "mysql:host=$this->servidor;dbname=$this->banco;charset=utf8mb4;";

        // CRIANDO OBJETOS DA CLASSE PDO
        $conexao = new PDO(
            $dns,
            $this->usuario,
            $this->senha,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        // RETORNAR O OBJETO DA CONEXÃO
        return $conexao;
    }
}

?>
