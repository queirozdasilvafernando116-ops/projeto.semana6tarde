<?php
// controllers/PizzaController.php
require_once 'models/Pizza.php';

class PizzaController {
    public function index() {
        $pizzaModel = new Pizza();
        $pizzas = $pizzaModel->allByCategory();
        include 'views/cardapio.php';
    }

    public function show($id) {
        if (!$id) { header('Location: index.php?page=cardapio'); exit; }
        $pizzaModel = new Pizza();
        $pizza = $pizzaModel->find($id);
        include 'views/pedido.php';
    }
}
