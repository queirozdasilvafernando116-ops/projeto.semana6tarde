<?php
// controllers/PedidoController.php
require_once 'models/Pizza.php';
require_once 'models/Pedido.php';
require_once 'models/ItemPedido.php';

class PedidoController {
    public function addToCart() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?page=login'); exit;
        }
        $id = $_POST['pizza_id'] ?? null;
        $qtd = max(1, (int)($_POST['quantidade'] ?? 1));
        if (!$id) { header('Location: index.php?page=cardapio'); exit; }
        $pizzaModel = new Pizza();
        $pizza = $pizzaModel->find($id);
        if (!$pizza) { header('Location: index.php?page=cardapio'); exit; }

        if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];
        // adicionar
        $_SESSION['carrinho'][] = [
            'pizza_id' => $pizza['id'],
            'nome' => $pizza['nome'],
            'preco' => $pizza['preco'],
            'quantidade' => $qtd
        ];
        header('Location: index.php?page=carrinho'); exit;
    }

    public function cart() {
        include 'views/carrinho.php';
    }

    public function removeFromCart() {
        $idx = $_GET['idx'] ?? null;
        if ($idx !== null && isset($_SESSION['carrinho'][$idx])) {
            unset($_SESSION['carrinho'][$idx]);
            $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
        }
        header('Location: index.php?page=carrinho'); exit;
    }

    public function confirm() {
        if (!isset($_SESSION['usuario'])) { header('Location: index.php?page=login'); exit; }
        $carrinho = $_SESSION['carrinho'] ?? [];
        if (empty($carrinho)) { header('Location: index.php?page=cardapio'); exit; }

        $pedidoModel = new Pedido();
        $itemModel = new ItemPedido();

        $total = 0;
        foreach ($carrinho as $item) $total += $item['preco'] * $item['quantidade'];

        // cria pedido
        $pedidoId = $pedidoModel->create($_SESSION['usuario']['id'], $total);

        // cria itens
        foreach ($carrinho as $item) {
            $itemModel->create($pedidoId, $item['pizza_id'], $item['quantidade'], $item['preco']);
        }

        // limpa carrinho
        $_SESSION['carrinho'] = [];

        // mostrar confirmação
        $pedido = $pedidoModel->find($pedidoId);
        include 'views/confirmacao.php';
    }
}
