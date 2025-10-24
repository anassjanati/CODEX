<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
    

        <h1 class="dashboard-title">Mes Bons de Livraison</h1>
        <a href="index.php?page=cree-bon-livraison" class="btn btn-success mb-3">
            + Nouveau Bon de Livraison
        </a>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Numéro Bon</th>
                        <th>Date Génération</th>
                        <th>Montant Total</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bons)): ?>
                        <?php foreach ($bons as $bon): ?>
                            <tr>
                                <td><?= htmlspecialchars($bon['numero_bon']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($bon['date_gen']))) ?></td>
                                <td><?= htmlspecialchars(number_format($bon['montant'], 2)) ?> MAD</td>
                                <td><?= htmlspecialchars($bon['statut']) ?></td>
                                <td>
                                    <a href="index.php?page=bon-livraison-detail&id=<?= $bon['id'] ?>" class="btn btn-sm btn-primary">Détail</a>
                                    <!-- Ajouter plus d'actions (PDF, signature...) selon besoin -->
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Aucun bon de livraison généré à ce jour.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'partials/footer.php'; ?>
