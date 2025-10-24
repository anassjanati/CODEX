<div class="login-page">
  <h2>Connexion Livreur</h2>
  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <form method="post" action="index.php?page=livreur-login">
    <input type="email" name="email" required placeholder="Email">
    <input type="password" name="password" required placeholder="Mot de passe">
    <button type="submit">Connexion</button>
  </form>
</div>
