<?php

require_once "UsuárioDAO.php";

session_start();

$emailDigitado = $_POST["email"];
$SenhaDigitada = $_POST["senha"];

if (!$emailDigitado || !$SenhaDigitada) {
    exit("Campos obrigatórios!");
}

$usuarioDAO = new UsuarioDAO();
$usuario = $usuarioDAO->buscarPorEmail($emailDigitado);

if ($usuario && $usuario["senha"] == $SenhaDigitada) {

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];

    header("Location: index.php");
    exit;

} else {

    exit("Email ou senha incorretos!");

}

?>
