<?php include 'partials/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">Détail du Bon de Livraison</h1>

        <?php if (isset($bon) && $bon): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Informations du Bon</strong></div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Numéro du Bon : </strong><?= htmlspecialchars($bon['numero_bon']) ?></li>
                    <li class="list-group-item"><strong>Date de génération : </strong><?= htmlspecialchars(date('d/m/Y H:i', strtotime($bon['date_gen']))) ?></li>
                    <li class="list-group-item"><strong>Statut : </strong><span class="badge bg-info text-white"><?= htmlspecialchars($bon['statut']) ?></span></li>
                    <li class="list-group-item"><strong>Montant total : </strong><?= htmlspecialchars(number_format($bon['montant'],2)) ?> MAD</li>
                    <li class="list-group-item"><strong>Historique : </strong><?= nl2br(htmlspecialchars($bon['historique'])) ?></li>
                </ul>
                <div class="mt-3">
                    <a href="index.php?page=Bons-de-livraison" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="index.php?page=bon-livraison-pdf&id=<?= $bon['id'] ?>" class="btn btn-primary" target="_blank">
                        <i class="fa fa-file-pdf"></i> Télécharger PDF
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header"><strong>Colis inclus dans ce Bon</strong></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Code Colis</th>
                                <th>Nom Complet</th>
                                <th>Téléphone</th>
                                <th>Adresse</th>
                                <th>Montant</th>
                                <th>Date Création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($colis)): ?>
                                <?php foreach ($colis as $c): ?>
                                <tr>
                                    <td><?= htmlspecialchars($c['code_envoi']) ?></td>
                                    <td><?= htmlspecialchars($c['nom_complet']) ?></td>
                                    <td><?= htmlspecialchars($c['telephone']) ?></td>
                                    <td><?= htmlspecialchars($c['adresse']) ?></td>
                                    <td><?= htmlspecialchars($c['montant'] ?? $c['prix'] ?? '0') ?> MAD</td>
                                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($c['date_creation']))) ?></td>
                                    <td>
                                        <a href="index.php?page=etiquette-colis&id=<?= $c['id'] ?>" class="btn btn-sm btn-success" target="_blank">
                                            <i class="fa fa-print"></i> Étiquette
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Aucun colis dans ce bon.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-danger">Bon de livraison introuvable.</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
