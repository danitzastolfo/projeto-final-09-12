<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login (Administrador)</h1><hr>
    <form action ="auth.php" method="post">
        <br><label>Email:</label>
        <input type="text" require name="email" placeholder="Digite seu e-mail"></input><br><br>

        <label>Senha:</label>
        <input type="password" require name="senha" placeholder="Digite sua senha"></input><br><br>

        <button type="submit">ENTRAR</button>
    </form>
</body>
</html>