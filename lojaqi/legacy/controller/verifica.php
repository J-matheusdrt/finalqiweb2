
<?php
// Sempre inicie a sessão no topo de qualquer script que a utilize.
session_start();

// --- LÓGICA DE LOGIN ---
// Verifica se os campos do formulário de login foram enviados.
if (isset($_POST['email']) && isset($_POST['pass'])) {

    // Dados "salvos" no sistema (substituir por banco de dados no futuro)
    $email_salvo = "teste@gmail.com";
    $pass_salvo_texto_puro = "1234"; // ATENÇÃO: Extremamente inseguro. Apenas para teste.

    $email_digitado = $_POST['email'];
    $senha_digitada = $_POST['pass'];

    // Validação
    if ($email_digitado == $email_salvo && $senha_digitada == $pass_salvo_texto_puro) {
        // Sucesso: Armazena o email na sessão para indicar que o usuário está logado.
        $_SESSION['usuario_logado'] = $email_digitado;
        // Redireciona para a página principal.
        header('Location: ../index.php');
        exit();
    } else {
        // Erro: Cria uma mensagem de erro na sessão.
        $_SESSION['erro_login'] = "Email ou senha inválidos.";
        // Redireciona de volta para a página de login para exibir o erro.
        header('Location: ../pages/loginusuario.php');
        exit();
    }
}

// --- LÓGICA DE CADASTRO ---
// Se não for login, verifica se são os campos do formulário de cadastro.
elseif (isset($_POST['email_cadastro']) && isset($_POST['senha_cadastro'])) {
    
    $email_cadastro = $_POST['email_cadastro'];
    // Em um sistema real, você salvaria os dados no banco de dados aqui.
    // Como não temos banco de dados, vamos simular o sucesso e logar o usuário automaticamente.

    // Sucesso: Armazena o email do novo usuário na sessão.
    $_SESSION['usuario_logado'] = $email_cadastro;
    // Redireciona para a página principal.
    header('Location: ../index.php');
    exit();

}

// --- ACESSO DIRETO ---
// Se o script for acessado sem enviar nenhum dos formulários, redireciona para a home.
else {
    header('Location: ../index.php');
    exit();
}
?>