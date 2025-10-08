<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/form-style.css">
    <?php  ?>
    <title>Login</title>
</head>



<body>
    <div class="form-container">
        <?php
            // Verifica se existe uma mensagem de erro na sessão
            if (isset($_SESSION['erro_login'])) {
                // Exibe a mensagem de erro
                echo '<p style="color: #ff8a8a; text-align: center; margin-bottom: 1rem;">' . $_SESSION['erro_login'] . '</p>';
                // Remove a mensagem da sessão para que ela não apareça novamente
                unset($_SESSION['erro_login']);
            }
        ?>
    <form action="../verifica.php" method="post">
            <h6>Login</h6>
            <input type="email" name="email" id="email" placeholder="Insira seu email" required>
            <br><br>
            <input type="password" name="pass" id="pass" placeholder="Insira sua senha" required>
            <br><br>
            <input id="btn-submit"type="submit" value="Entrar">
            <br>
            <li class="link-volta"><a href="../index.php">Voltar</a></li>
            
        </form>
    </div>
</body>
</html>