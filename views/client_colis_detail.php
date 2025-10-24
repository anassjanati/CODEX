<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">Colis Détail #<?= htmlspecialchars($colis['code_envoi'] ?? $colis['id']) ?></h1>
        <?php if ($colis): ?>
        <table class="table table-bordered">
            <tr><th>Numéro commande</th><td><?= htmlspecialchars($colis['numero_commande']) ?></td></tr>
            <tr><th>Nom complet</th><td><?= htmlspecialchars($colis['nom_complet']) ?></td></tr>
            <tr><th>Adresse</th><td><?= htmlspecialchars($colis['adresse']) ?></td></tr>
            <tr><th>Téléphone</th><td><?= htmlspecialchars($colis['telephone']) ?></td></tr>
            <tr><th>Ville</th><td><?= htmlspecialchars($colis['ville_id']) ?></td></tr>
            <tr><th>Montant</th><td><?= htmlspecialchars($colis['montant'] ?? $colis['prix'] ?? '') ?></td></tr>
            <tr><th>Statut</th><td><?= htmlspecialchars($colis['statut']) ?></td></tr>
            <tr><th>Date création</th><td><?= htmlspecialchars($colis['date_creation']) ?></td></tr>
        </table>
        <?php else: ?>
            <div class="alert alert-danger">Colis introuvable</div>
        <?php endif; ?>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
</body>
</html>
