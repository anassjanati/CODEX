<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">
            Bonjour <?= htmlspecialchars($client_nom) ?>,<br>
            <span>Mes Colis</span>
        </h1>

        <form method="get" action="">
            <input type="hidden" name="page" value="mes-colis">
            <select name="statut" onchange="this.form.submit()" style="margin-bottom:12px;">
                <option value="">-- Tous statuts --</option>
                <option value="En attente" <?= @$_GET['statut']=='En attente' ? 'selected' : '' ?>>En attente</option>
                <option value="Livré" <?= @$_GET['statut']=='Livré' ? 'selected' : '' ?>>Livré</option>
                <option value="Retourné" <?= @$_GET['statut']=='Retourné' ? 'selected' : '' ?>>Retourné</option>
                <option value="Ramassé" <?= @$_GET['statut']=='Ramassé' ? 'selected' : '' ?>>Ramassé</option>
            </select>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Code Envoi</th>
                        <th>Numéro Commande</th>
                        <th>Nom Complet</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($colis_list)): ?>
                        <?php foreach ($colis_list as $colis): ?>
                            <tr>
                                <td><?= htmlspecialchars($colis['code_envoi']) ?></td>
                                <td><?= htmlspecialchars($colis['numero_commande']) ?></td>
                                <td><?= htmlspecialchars($colis['nom_complet']) ?></td>
                                <td><?= htmlspecialchars($colis['ville_id']) ?></td>
                                <td><?= htmlspecialchars($colis['montant'] ?? $colis['prix'] ?? '') ?></td>
                                <td><?= htmlspecialchars($colis['statut']) ?></td>
                                <td><?= htmlspecialchars($colis['date_creation']) ?></td>
                                <td>
                                    <a href="index.php?page=colis-detail&id=<?= $colis['id'] ?>" class="btn btn-sm btn-primary">Détail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8">Aucun colis trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
</body>
</html>
