<?php include 'views/layout/header.php'; ?>

<h2>🛒 Seu Carrinho</h2>

<?php if (empty($_SESSION['carrinho'])): ?>
  <p>Seu carrinho está vazio.</p>
  <a class="btn" href="index.php?page=cardapio">Voltar ao Cardápio</a>
<?php else: ?>
  <table class="tabela">
    <thead><tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Ação</th></tr></thead>
    <tbody>
      <?php $total = 0; foreach ($_SESSION['carrinho'] as $i => $item): ?>
        <tr>
          <td><?php echo htmlspecialchars($item['nome']); ?></td>
          <td><?php echo (int)$item['quantidade']; ?></td>
          <td>R$ <?php echo number_format($item['preco'] * $item['quantidade'],2,',','.'); ?></td>
          <td><a href="index.php?page=pedido_remover&idx=<?php echo $i; ?>" class="link-remover">Remover</a></td>
        </tr>
      <?php $total += $item['preco'] * $item['quantidade']; endforeach; ?>
    </tbody>
  </table>

  <p class="total">Total: R$ <?php echo number_format($total,2,',','.'); ?></p>

  <form method="POST" action="index.php?page=pedido_confirmar">
    <button class="btn confirmar" type="submit">Confirmar Pedido</button>
  </form>
  <a class="btn secundario" href="index.php?page=cardapio">Continuar Comprando</a>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>
