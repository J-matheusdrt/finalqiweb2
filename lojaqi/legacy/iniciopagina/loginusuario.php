<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo "<link rel='stylesheet' href='estilo.css'>"; ?>
    <title>Login</title>
</head>



<body>
    <form action="verifica.php" method="post">
        <h6>Login</h6>
        <input type="email" name="email" id="email" placeholder="Insira seu email" required>
        <br><br>
        <input type="password" name="pass" id="pass" placeholder="Insira sua senha" required>
        <br><br>
        <input id="entrar"type="submit" value="Entrar">
        <br>
        <li id="volta"><a href="index.html">Voltar</a></li>
        
    </form>
</body>
</html>