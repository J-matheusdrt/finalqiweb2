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
    <title>Cadastro</title>
</head>
<body>
    <div class="form-container">
    <form id="cadastro" action="/auth/register" method="post">
        <h6>Cadastro</h6>
        <input type="text" name="name" id="name" placeholder="Seu nome completo" required>
        <br><br>
        <input type="email" name="email" id="email" placeholder="Insira seu email" required>
        <br><br>
        <input type="password" name="password" id="password" placeholder="Insira sua senha" required>
        <br><br>
        <input type="tel" name="phone" id="phone" placeholder="Telefone para contato" required>
        <br><br>
        <input id="btn-submit" type="submit" value="Cadastrar">
        <li class="link-volta"><a href="/">Voltar</a></li>
    </form>
    </div>
</body>
</html>