<?php include 'views/layout/header.php'; ?>
<?php if (!isset($pizza)): header('Location: index.php?page=cardapio'); exit; endif; ?>

<div class="pedido-card">
  <h2><?php echo htmlspecialchars($pizza['nome']); ?></h2>
  <p class="descricao"><?php echo htmlspecialchars($pizza['descricao']); ?></p>
  <p class="preco">R$ <?php echo number_format($pizza['preco'],2,',','.'); ?></p>

  <form method="POST" action="index.php?page=pedido_adicionar">
    <input type="hidden" name="pizza_id" value="<?php echo $pizza['id']; ?>">
    <label>Quantidade: <input type="number" name="quantidade" value="1" min="1"></label><br>
    <button class="btn" type="submit">Adicionar ao Carrinho</button>
    <a class="btn secundario" href="index.php?page=cardapio">Voltar</a>
  </form>
  <p class="aviso">⚠ Cada pedido tem um prazo de 5 minutos para pedir novamente.</p>
</div>

<?php include 'views/layout/footer.php'; ?>

