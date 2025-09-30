<?php include 'views/layout/header.php'; ?>

<div class="confirm">
  <div class="ok">✔</div>
  <h2>Pedido recebido e já está sendo preparado!</h2>
  <p>Prazo estimado para novo pedido: <b>5 minutos</b>.</p>

  <?php if (isset($pedido)): ?>
    <p>Pedido Nº: <b><?php echo $pedido['id']; ?></b></p>
    <p>Cliente: <b><?php echo htmlspecialchars($pedido['nome_usuario'] ?? '—'); ?></b></p>
    <p>Total: <b>R$ <?php echo number_format($pedido['total'],2,',','.'); ?></b></p>
  <?php endif; ?>

  <a class="btn" href="index.php?page=cardapio">Voltar ao Cardápio</a>
</div>

<?php include 'views/layout/footer.php'; ?>
