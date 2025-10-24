<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/sidebar_admin.php'; ?>
<div class="main-content" style="background:#f7f8fa; min-height:100vh;">
    <div class="page-header" style="display:flex; align-items:center; justify-content:space-between; margin-bottom:32px;">
        <div>
            <h2 style="font-size:2rem; font-weight:bold; display:flex; align-items:center;">
                <i class="fas fa-users" style="margin-right:10px; color:#2196F3;"></i> Gestion des clients
            </h2>
        </div>
        <!-- Search bar placeholder for future search/filter feature -->
        <!-- <input type="text" class="input" placeholder="Rechercher un client..." style="width:250px;"> -->
    </div>

    <div class="card" style="padding:24px; max-width:850px; background:#fff; border-radius:9px; margin:0 auto 28px auto; box-shadow:0 2px 12px #0001;">
        <form method="post" action="index.php?page=clients&action=create" class="form-inline" style="display:flex; gap:18px; flex-wrap:wrap;">
            <input type="text" name="nom" required placeholder="Nom complet" class="input" style="flex:1; padding:10px; border-radius:5px; border:1px solid #eee;">
            <input type="email" name="email" required placeholder="Email" class="input" style="flex:1; padding:10px; border-radius:5px; border:1px solid #eee;">
            <input type="password" name="password" required placeholder="Mot de passe" class="input" style="flex:1; padding:10px; border-radius:5px; border:1px solid #eee;">
            <button type="submit" class="btn-cta" style="padding:10px 24px; background:#2196F3; color:#fff; border-radius:5px; border:none; font-size:1rem; display:flex; align-items:center; gap:7px;">
                <i class="fas fa-user-plus"></i> Créer client
            </button>
        </form>
    </div>

    <div class="table-responsive" style="max-width:950px; margin:0 auto; background:#fff; border-radius:8px; box-shadow:0 1px 8px #0001;">
        <table class="table table-striped" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#2196F3; color:#fff;">
                    <th style="padding:12px;">ID</th>
                    <th style="padding:12px;">Nom</th>
                    <th style="padding:12px;">Email</th>
                    <th style="padding:12px;">Statut</th>
                    <th style="padding:12px;">Activation</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr style="border-top:1px solid #eee; background:<?= $client['actif'] ? "#f9fcff" : "#ffeaea" ?>;">
                        <td style="padding:10px;"><?= htmlspecialchars($client['id']) ?></td>
                        <td style="padding:10px;"><?= htmlspecialchars($client['nom']) ?></td>
                        <td style="padding:10px;"><?= htmlspecialchars($client['email']) ?></td>
                        <td style="padding:10px;">
                            <span class="badge" style="padding:6px 18px; border-radius:22px; background:<?= $client['actif'] ? "#43a047" : "#e53935" ?>; color:#fff; font-weight:500;">
                                <?= $client['actif'] ? 'Actif' : 'Désactivé' ?>
                            </span>
                        </td>
                        <td style="padding:10px;">
                            <a href="index.php?page=clients&action=toggle&client_id=<?= $client['id'] ?>"
                               class="btn"
                               style="padding:7px 22px; border-radius:5px; border:none; font-size:1rem; color:#fff; background:<?= $client['actif'] ? "#e53935" : "#43a047" ?>; text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                                <i class="fas <?= $client['actif'] ? 'fa-user-times' : 'fa-user-check' ?>"></i>
                                <?= $client['actif'] ? 'Désactiver' : 'Activer' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div> <!-- .main-content -->
