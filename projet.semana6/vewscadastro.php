<?php include 'views/layout/header.php'; ?>
<div class="login-box">
  <h2>Cadastro</h2>
  <?php if (!empty($error)): ?><p class="erro"><?php echo $error; ?></p><?php endif; ?>
  <form method="POST" action="index.php?page=cadastro">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button class="btn" type="submit">Cadastrar</button>
  </form>
  <p>Já tem conta? <a href="index.php?page=login">Entrar</a></p>
</div>
<?php include 'views/layout/footer.php'; ?>


