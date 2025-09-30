<?php include 'views/layout/header.php'; ?>
<div class="login-box">
  <h2>Entrar</h2>
  <?php if (!empty($error)): ?><p class="erro"><?php echo $error; ?></p><?php endif; ?>
  <form method="POST" action="index.php?page=login">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button class="btn" type="submit">Entrar</button>
  </form>
  <p>Não tem conta? <a href="index.php?page=cadastro">Cadastre-se</a></p>
</div>
<?php include 'views/layout/footer.php'; ?>
