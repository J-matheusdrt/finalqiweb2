
<?php session_start(); ?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Camas - Taeky Móveis</title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="imagens/logo2.png" type="image/x-icon">
    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="../css/estilo.css">
    <link rel="stylesheet" type="text/css" href="../css/produtos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1 class="titulo-categoria">Camas</h1>
       <section class="grid-produtos">

            <!-- Produto 1 -->
            <a href="cart.php?add_image=imagem/banheiro1.png" class="card-produto">
                <img src="https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQi8IQPDnlhHNeVD41VdQh-t92jaHJ_9sVZ05CjHmKISot0DAQOONFdSwnAipfeTrCQAxy8kwFJQUWLrQasrvLiOpS29xilUsOKH4pm0UU2wTtm2RS2pC-uqA" alt="Gabinete de Banheiro" >
                <div class="card-info">
                    <h3>Cama Solteiro Classic</h3>
                    
                    <p class="preco">R$ 899,90</p>
                    <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagem/banheiro1.png'">Comprar</button>
                </div>

            <a href="cart.php?add_image=imagem/banheiro1.png" class="card-produto">
                <img src="https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcTl8L0eFuzye_AjfM-WKqbSg5lAmc3LZBtGOOGFbBaYc1glDpa3YCAcng2MZ4zBGp_MN4PSyeN2pi2ZbhCzhuSMZrKyDlI6OFxgapwjlHHk3HngTSJC4qFZ" alt="Gabinete de Banheiro" >
                <div class="card-info">
                    <h3>Cama Casal Elegance</h3>
                  
                    <p class="preco">R$ 1199,90</p>
                    <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagem/banheiro1.png'">Comprar</button>
                </div>

            <a href="cart.php?add_image=imagem/banheiro1.png" class="card-produto">
                <img src="https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRY80wTDsq621lFZHKG3aQxS4NRZNXFM5xHtwD56tGFyHd2OM4KUnYtTxVtxG1-AqWdeogoyZEf6IMP29JWRPNEsWeHias1r_ZEA1t8efo3B8Z4lX_-6hwp" alt="Gabinete de Banheiro" >
                <div class="card-info">
                    <h3>Cama Box Baú</h3>
        
                    <p class="preco">R$ 1299,90</p>
                    <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagem/banheiro1.png'">Comprar</button>
                </div>

            <a href="cart.php?add_image=imagem/banheiro1.png" class="card-produto">
                <img src="https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRcCPqZTIc3HrP127e-REeuvXY3i2GaSV7XO4kJ-TwZYIlBoS6rzYcgtaBLIg1nvB2usrbYQwEAYnPI3BG3InaTNnN0l733EA" alt="Gabinete de Banheiro" >
                <div class="card-info">
                    <h3>Cama Infantil
                    </h3>
                 
                    <p class="preco">R$ 599,90</p>
                    <button class="btn-comprar" onclick="location.href='cart.php?add_image=imagem/banheiro1.png'">Comprar</button>
                </div>
</section>

       
                
            <!-- Adicione mais produtos -->
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>