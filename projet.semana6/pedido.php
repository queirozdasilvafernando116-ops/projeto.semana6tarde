<?php
// models/Pedido.php
require_once 'config/db.php';

class Pedido {
    public function create($usuario_id, $total) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status) VALUES (?, ?, 'em_preparo')");
        $stmt->execute([$usuario_id, $total]);
        return $pdo->lastInsertId();
    }

    public function find($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT p.*, u.nome as nome_usuario FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
