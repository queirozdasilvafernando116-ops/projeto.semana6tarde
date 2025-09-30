<?php include 'views/layout/header.php'; ?>

<h1 class="pizzaria fk">🍕 Cardápio Virtual</h1>
<p class="fk sabores">Visualize, personalize e adicione ao carrinho via tablet.</p>

<?php foreach ($pizzas as $categoria => $lista): ?>
  <section class="categoria">
    <h2><?php echo htmlspecialchars($categoria); ?></h2>
    <div class="grid">
      <?php foreach ($lista as $p): ?>
        <div class="card">
          <?php if ($p['imagem']): ?>
            <img src="<?php echo htmlspecialchars($p['imagem']); ?>" alt="">
          <?php else: ?>
            <div class="placeholder">Imagem</div>
          <?php endif; ?>
          <h3><?php echo htmlspecialchars($p['nome']); ?></h3>
          <p class="descricao"><?php echo htmlspecialchars($p['descricao']); ?></p>
          <p class="preco">R$ <?php echo number_format($p['preco'],2,',','.'); ?></p>

          <form method="POST" action="index.php?page=pedido_adicionar">
            <input type="hidden" name="pizza_id" value="<?php echo $p['id']; ?>">
            <label>Qtd: <input type="number" name="quantidade" value="1" min="1" style="width:60px"></label>
            <button class="btn" type="submit">Adicionar ao Carrinho</button>
            <a class="btn secundario" href="index.php?page=ver_pizza&id=<?php echo $p['id']; ?>">Ver</a>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>

<?php include 'views/layout/footer.php'; ?>
