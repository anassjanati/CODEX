<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/sidebar_admin.php'; ?>
<div class="main-content">
    <h2><i class="fas fa-user"></i> Tous les livreurs</h2>
    <table class="table table-striped" style="width:100%; margin-top:20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Ville</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livreurs as $livreur): ?>
                <tr style="background:<?= $livreur['statut']=='actif' ? "#f9fcff" : "#ffeaea" ?>;">
                    <td><?= $livreur['id'] ?></td>
                    <td><?= htmlspecialchars($livreur['nom']) ?></td>
                    <td><?= htmlspecialchars($livreur['email']) ?></td>
                    <td><?= htmlspecialchars($livreur['telephone']) ?></td>
                    <td><?= htmlspecialchars($livreur['ville_id']) ?></td>
                    <td>
                        <span class="badge" style="padding:6px 18px; border-radius:22px; background:<?= $livreur['statut']=='actif' ? "#43a047" : "#e53935" ?>; color:#fff; font-weight:500;">
                            <?= $livreur['statut']=='actif' ? 'Actif' : 'Inactif' ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?page=toggle-livreur&id=<?= $livreur['id'] ?>&statut=<?= $livreur['statut'] ?>" class="btn"
                           style="padding:7px 22px; border-radius:5px; border:none; font-size:1rem; color:#fff; background:<?= $livreur['statut']=='actif' ? "#e53935" : "#43a047" ?>; text-decoration:none;">
                            <i class="fas <?= $livreur['statut']=='actif' ? 'fa-user-times' : 'fa-user-check' ?>"></i>
                            <?= $livreur['statut']=='actif' ? 'Désactiver' : 'Activer' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php?page=admin-add-livreur" class="btn" style="margin-top:22px; background:#2196F3; color:#fff; border-radius:5px;">+ Ajouter livreur</a>
</div>
