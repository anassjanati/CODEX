<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_admin.php'; ?>
    <div class="main-content">

        <h1 class="dashboard-title">Dashboard Admin</h1>
        <div class="row mb-4">
            <!-- Statistiques rapides -->
            <div class="col"><span class="badge badge-info">Colis total : <?= count($colis_list) ?></span></div>
            <!-- Ajoute ici stats clients/livreurs si tu veux -->
        </div>
        
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code Envoi</th>
                    <th>Client</th>
                    <th>Date création</th>
                    <th>Statut actuel</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($colis_list as $colis): ?>
                <tr>
                    <td><?= $colis['id'] ?></td>
                    <td><?= htmlspecialchars($colis['code_envoi']) ?></td>
                    <td><?= htmlspecialchars($colis['nom'] ?? '') ?></td>
                    <td><?= htmlspecialchars($colis['date_creation']) ?></td>
                    <td><?= htmlspecialchars($colis['status'] ?? '') ?></td>
                    <td><?= htmlspecialchars($colis['montant']) ?> MAD</td>
                    <td>
                        <a href="index.php?page=colis-detail-admin&id=<?= $colis['id'] ?>" class="btn btn-sm btn-primary">Détail</a>
                        <a href="index.php?page=delete-colis&id=<?= $colis['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce colis ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>
<?php include 'partials/footer.php'; ?>
