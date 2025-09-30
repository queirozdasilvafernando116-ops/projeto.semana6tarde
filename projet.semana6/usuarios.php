<?php
// models/Usuario.php
require_once 'config/db.php';

class Usuario {
    public function authenticate($email, $senha) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
        $stmt->execute([$email, $senha]); // senha simples aqui; em produção use password_hash
        return $stmt->fetch();
    }

    public function create($nome, $email, $senha) {
        global $pdo;
        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            return $stmt->execute([$nome, $email, $senha]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
