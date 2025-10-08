<?php
session_start();
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/form-style.css">
    <title>Login</title>
</head>
<body>
    <div class="form-container">
        <?php
            if (isset($_SESSION['erro_login'])) {
                echo '<p style="color: #ff8a8a; text-align: center; margin-bottom: 1rem;">' . $_SESSION['erro_login'] . '</p>';
                unset($_SESSION['erro_login']);
            }
        ?>
        <form action="/auth/login" method="post">
            <h6>Login</h6>
            <input type="email" name="email" id="email" placeholder="Insira seu email" required>
            <br><br>
            <input type="password" name="pass" id="pass" placeholder="Insira sua senha" required>
            <br><br>
            <input id="btn-submit" type="submit" value="Entrar">
            <br>
            <li class="link-volta"><a href="/">Voltar</a></li>
        </form>
    </div>
</body>
</html>