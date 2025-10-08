
<?php session_start(); ?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Guarda-Roupas - Taeky Móveis</title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="imagens/logo2.png" type="image/x-icon">
    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="../css/estilo.css">
    <link rel="stylesheet" type="text/css" href="../css/produtos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1 class="titulo-categoria">Guarda-Roupas</h1>
        <div class="grid-produtos">
            <!-- Produto 1 -->
            <a href="cart.php?add_image=imagens/produtos/guarda1.jpg" class="card-produto">
                <img src="data:image/webp;base64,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" alt="Guarda-Roupa Casal">
                <div class="card-info">
                    <h3>Guarda-Roupa Casal Imperial</h3>
                        <p class="preco">R$ 2.199,90</p>
                        <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagens/produtos/guarda1.jpg'">Comprar</button>
                </div>
            </a>
            <!-- Produto 2 -->
            <a href="cart.php?add_image=imagens/produtos/guarda2.jpg" class="card-produto">
                <img src="https://m.media-amazon.com/images/I/51HxsLzm86L.jpg" alt="Guarda-Roupa Solteiro">
                <div class="card-info">
                    <h3>Guarda-Roupa Solteiro Compact</h3>
                        <p class="preco">R$ 999,90</p>
                        <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagens/produtos/guarda2.jpg'">Comprar</button>
                </div>
            </a>
            <!-- Adicione mais produtos -->
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>