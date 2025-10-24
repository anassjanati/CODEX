<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Espace Admin - COD Expresse</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="Public/assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="login-bg">
  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-left">
        <img src="Public/assets/images/admin.jpg" alt="Admin COD">
      </div>
      <div class="login-right">
        <h2 class="login-title">Espace Admin</h2>
        <img src="Public/assets/images/logo.png" alt="Logo COD" class="login-logo">
        <?php if(!empty($erreur)): ?>
          <div class="error-msg"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <form method="post" class="login-form">
          <label>
            Email
            <input type="email" name="email" required placeholder="Email administrateur" value="<?= htmlspecialchars($email ?? '') ?>">
          </label>
          <label>
            Mot de passe
            <input type="password" name="password" required>
          </label>
          <div class="login-options">
            <label>
              <input type="checkbox" onclick="document.querySelector('input[name=password]').type=this.checked?'text':'password';"> Afficher mot de passe
            </label>
          </div>
          <button type="submit" class="btn-cta">Connexion</button>
        </form>
        <div class="login-social">
          <!-- Réseaux admin si besoin -->
        </div>
      </div>
    </div>
    <footer class="login-footer">
      Copyright © <?=date('Y')?>. Réalisé par <a href="#">Easy Track</a>
    </footer>
  </div>
</div>
</body>
</html>
