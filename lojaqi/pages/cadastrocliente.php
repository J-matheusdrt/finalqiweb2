<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/form-style.css">
    <title>Cadastro</title>
</head>

<body>
    <div class="form-container">
    <?php if (!empty($_SESSION['erro_cadastro'])): ?>
        <p style="color:#ff8a8a; text-align:center; margin-bottom:12px"><?php echo htmlspecialchars($_SESSION['erro_cadastro']); unset($_SESSION['erro_cadastro']); ?></p>
    <?php endif; ?>
    <form id="cadastro" action="../verifica.php" method="post">
        <h6>Cadastro</h6>
        <input type="text" name="name_cadastro" id="name_cadastro" placeholder="Seu nome completo" required>
        <br><br>
        <input type="email" name="email_cadastro" id="email_cadastro" placeholder="Insira seu email" required>
        <br><br>
        <input type="password" name="senha_cadastro" id="senha_cadastro" placeholder="Insira sua senha" required>
        <br><br>
        <input type="tel" name="contato_cadastro" id="contato_cadastro" placeholder="Telefone para contato">
        <br><br>
        <input type="submit" value="Cadastrar">
        <br><br>
        <li class="link-volta"><a href="../index.php">Voltar</a></li>
    </form>
    </div>
</body>
</html>