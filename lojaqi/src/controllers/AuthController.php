<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $user;

    public function __construct() {
        session_start();
        $this->user = new User();
    }

    public function login($email, $senha) {
        if ($this->user->authenticate($email, $senha)) {
            $_SESSION['usuario_logado'] = [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email
            ];
            return true;
        }
        return false;
    }

    public function register($name, $email, $senha, $phone) {
        if ($this->user->findByEmail($email)) {
            return false;
        }

        if ($this->user->create($name, $email, $senha, $phone)) {
            $_SESSION['usuario_logado'] = [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email
            ];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['usuario_logado']);
    }

    public function getLoggedInUser() {
        return $_SESSION['usuario_logado'] ?? null;
    }

    public function logout() {
        unset($_SESSION['usuario_logado']);
        session_destroy();
    }
}