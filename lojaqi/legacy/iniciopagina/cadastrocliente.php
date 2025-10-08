<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo "<link rel='stylesheet' href='estilo1.css'>"; ?>
    <title>Cadastro</title>
</head>



<body>
    <div id=cadastrousuarios>
    <form id="cadastro" action="verifica.php" method="post">
        <h6>Cadastro</h6>
        <input type="email" name="email_cadastro" id="email_cadastro" placeholder="Insira seu email" required>
        <br><br>
        <input type="password" name="senha_cadastro" id="senha_cadastro" placeholder="Insira sua senha" required>
        <br><br>
        <input type="contato" name="contato_cadastro" id="contato_cadastro" placeholder="telefone para contato" required>
        <br><br>
        <input id="botao" type="submit" value="Entrar">
        <li id="volta"><a href="index.html">Voltar</a></li>
    </form>
    </div>
</body>
</html>