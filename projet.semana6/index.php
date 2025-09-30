<?php
// index.php
session_start();

// rota via ?page=...
$page = $_GET['page'] ?? 'cardapio';

switch ($page) {
    case 'cardapio':
        require 'controllers/PizzaController.php';
        $c = new PizzaController();
        $c->index();
        break;

    case 'ver_pizza':
        require 'controllers/PizzaController.php';
        $c = new PizzaController();
        $c->show($_GET['id'] ?? null);
        break;

    case 'pedido_adicionar':
        require 'controllers/PedidoController.php';
        $c = new PedidoController();
        $c->addToCart();
        break;

    case 'carrinho':
        require 'controllers/PedidoController.php';
        $c = new PedidoController();
        $c->cart();
        break;

    case 'pedido_remover':
        require 'controllers/PedidoController.php';
        $c = new PedidoController();
        $c->removeFromCart();
        break;

    case 'pedido_confirmar':
        require 'controllers/PedidoController.php';
        $c = new PedidoController();
        $c->confirm();
        break;

    case 'login':
        require 'controllers/UsuarioController.php';
        $c = new UsuarioController();
        $c->login();
        break;

    case 'logout':
        require 'controllers/UsuarioController.php';
        $c = new UsuarioController();
        $c->logout();
        break;

    case 'cadastro':
        require 'controllers/UsuarioController.php';
        $c = new UsuarioController();
        $c->register();
        break;

    default:
        echo "Página não encontrada.";
}
