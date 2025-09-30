<?php
// controllers/UsuarioController.php
require_once 'models/Usuario.php';

class UsuarioController {
    public function login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $usuarioModel = new Usuario();
            $user = $usuarioModel->authenticate($email, $senha);
            if ($user) {
                $_SESSION['usuario'] = $user;
                header('Location: index.php?page=cardapio'); exit;
            } else $error = 'Email ou senha inválidos.';
        }
        include 'views/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?page=login'); exit;
    }

    public function register() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = trim($_POST['senha'] ?? '');
            $u = new Usuario();
            $ok = $u->create($nome, $email, $senha);
            if ($ok) {
                header('Location: index.php?page=login'); exit;
            } else $error = 'Erro ao cadastrar (email talvez já exista).';
        }
        include 'views/cadastro.php';
    }
}
