<?php
// models/ItemPedido.php
require_once 'config/db.php';

class ItemPedido {
    public function create($pedido_id, $pizza_id, $quantidade, $preco_unitario) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, pizza_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
        $stmt->execute([$pedido_id, $pizza_id, $quantidade, $preco_unitario]);
        return $pdo->lastInsertId();
    }
}
