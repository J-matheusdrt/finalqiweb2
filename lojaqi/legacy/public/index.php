<?php
session_start();
require_once __DIR__ . '/../src/controllers/AuthController.php';

$auth = new AuthController();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Taeky Móveis</title>
    <meta charset="utf-8">
    <meta name="author" content="joão,Thiago,Erick,Eduardo,Joaquim">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="página com html e css">
    <meta name="keywords" content="HTML, CSS, JS, Web, Design, php, Móveis">
    <link rel="shortcut icon" href="/projeto/lojaqi/public/assets/images/logo2.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="/projeto/lojaqi/public/assets/css/estilo.css">
</head>
<body>
    <?php include __DIR__ . '/../src/views/components/header.php'; ?>

    <main>
        <h1>Bem-vindo à Taeky Móveis</h1>
        <p>Onde o design encontra o conforto. Explore nossas categorias e encontre a peça perfeita para o seu lar.</p>
    </main>

    <?php include __DIR__ . '/../src/views/components/footer.php'; ?>
</body>
</html>