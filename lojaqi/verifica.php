<?php
// Sempre inicie a sessão no topo de qualquer script que a utilize.
session_start();

require_once __DIR__ . '/src/models/User.php';

$userModel = new User();

// --- LOGIN ---
if (isset($_POST['email']) && isset($_POST['pass'])) {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['pass'] ?? '';

    if (!$email) {
        $_SESSION['erro_login'] = 'Email inválido.';
        header('Location: loginusuario.php');
        exit;
    }

    if ($userModel->findByEmail($email) && $userModel->authenticate($email, $password)) {
        $_SESSION['usuario_logado'] = $userModel->email;
        $_SESSION['usuario_id'] = $userModel->id;
        header('Location: index.php');
        exit;
    }

    $_SESSION['erro_login'] = 'Email ou senha inválidos.';
    header('Location: loginusuario.php');
    exit;

}

// --- REGISTRO ---
elseif (isset($_POST['email_cadastro']) && isset($_POST['senha_cadastro'])) {
    $name = trim($_POST['name_cadastro'] ?? '');
    $email = filter_var($_POST['email_cadastro'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['senha_cadastro'] ?? '';
    $phone = trim($_POST['contato_cadastro'] ?? '');

    if (!$name || !$email || strlen($password) < 4) {
        $_SESSION['erro_cadastro'] = 'Preencha nome, email válido e senha (min 4 caracteres).';
        header('Location: cadastrocliente.php');
        exit;
    }

    // Prevent duplicate emails
    if ($userModel->findByEmail($email)) {
        $_SESSION['erro_cadastro'] = 'Este email já está cadastrado.';
        header('Location: cadastrocliente.php');
        exit;
    }

    $ok = $userModel->create($name, $email, $password, $phone);
    if ($ok) {
        // Auto-login after register
        $_SESSION['usuario_logado'] = $userModel->email;
        $_SESSION['usuario_id'] = $userModel->id;
        header('Location: index.php');
        exit;
    }

    $_SESSION['erro_cadastro'] = 'Erro ao registrar. Tente novamente.';
    header('Location: cadastrocliente.php');
    exit;

} else {
    // No form submitted, redirect to home
    header('Location: index.php');
    exit;
}

?>