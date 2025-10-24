<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/sidebar_admin.php'; ?>
<div class="main-content">
    <h2>Ajouter un nouveau livreur</h2>
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="index.php?page=admin-add-livreur">
        <input type="text" name="nom" required placeholder="Nom"  >
        <input type="email" name="email" required placeholder="Email"  >
        <input type="text" name="telephone" required placeholder="Téléphone"  >
        <input type="number" name="ville_id" required placeholder="ID Ville"  >
        <input type="password" name="password" required placeholder="Mot de passe" >
        <button type="submit">Ajouter livreur</button>
    </form>
</div>
