<?php
// models/Pizza.php
require_once 'config/db.php';

class Pizza {
    public function allByCategory() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM pizzas ORDER BY categoria, nome");
        $rows = $stmt->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['categoria']][] = $r;
        }
        return $out;
    }

    public function find($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM pizzas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
