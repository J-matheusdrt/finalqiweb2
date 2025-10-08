
<?php session_start(); ?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Sofás - Taeky Móveis</title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="imagens/logo2.png" type="image/x-icon">
    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="../css/estilo.css">
    <link rel="stylesheet" type="text/css" href="../css/produtos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1 class="titulo-categoria">Sofás</h1>
        <div class="grid-produtos">
            <!-- Produto 1 -->
            <a href="cart.php?add_image=imagens/produtos/sofa1.jpg" class="card-produto">
                <img src="https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcQCuS37WnQm5C09T0CwCzhCGdNoTDPBByTKswPS3W6oqDExGoxf39vA3C3zjyX4g9ljxruHLkxd_ZB2kVV57tUiHD--5is5LwnuesXkjNlQAZB0pEQfWfilaCg" alt="Sofá 3 Lugares">
                <div class="card-info">
                          <h3>Sofá 3 Lugares Confort</h3>
                          <p class="preco">R$ 2.899,90</p>
                              <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagens/produtos/sofa1.jpg'">Comprar</button>
                </div>
            </a>
            <!-- Adicione mais produtos -->
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>