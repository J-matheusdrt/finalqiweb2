<?php session_start(); ?> 

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Taeky Móveis</title>
    <meta charset="utf-8">
    <meta name="author" content="joão,Thiago,Erick,Eduardo,Joaquim">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="página com html e css">
    <meta name="keywords" content="HTML, CSS, JS, Web, Design, php, Móveis">
    <link rel="shortcut icon" href="imagens/logo2.png" type="image/x-icon">
    
    <link rel="stylesheet" type="text/css" href="../css/estilo.css">
</head>
<body>

    <header class="header-principal">
        <div class="logo">
            <a href="index.php">TAEKY MÓVEIS</a>
        </div>
        <nav class="nav-principal">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li>
                    <a href="#">Categorias</a>
                    <!-- Submenu para categorias -->
                    <ul>
                        <li><a href="banheiro.php">Banheiro</a></li>
                        <li><a href="camas.php">Camas</a></li>
                        <li><a href="conjunto.php">Conjunto Sala de Jantar</a></li>
                        <li><a href="guardaroupas.php">Guarda-roupas</a></li>
                        <li><a href="mesas.php">Mesas</a></li>
                        <li><a href="sofas.php">Sofás</a></li>
                
                    </ul>
                </li>
                <li><a href="../loginusuario.php">Login</a></li>
                <li><a href="../cadastrocliente.php">Cadastrar</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Bem-vindo à Taeky Móveis</h1>
        <p>Onde o design encontra o conforto. Explore nossas categorias e encontre a peça perfeita para o seu lar.</p>
    </main>

    <footer>
        <p>&copy; 2025 Taeky Móveis. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
