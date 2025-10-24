<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">

        <h1 class="dashboard-title">
            Bonjour <?= htmlspecialchars($client_nom) ?>,<br>
            <span>Tableau de bord client</span>
        </h1>

        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-box"></i></div>
                <div class="card-info">
                    <h4>Colis en attente</h4>
                    <span><?= $stats['attente'] ?></span>
                </div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                <div class="card-info">
                    <h4>Colis Livré</h4>
                    <span><?= $stats['livre'] ?></span>
                </div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-undo"></i></div>
                <div class="card-info">
                    <h4>Retourné</h4>
                    <span><?= $stats['retourne'] ?></span>
                </div>
            </div>
        </div>

        <div class="dashboard-row">
            <div class="dashboard-col dashboard-chart">
                <h3>Statistiques récentes</h3>
                <img src="assets/images/dashboard-chart-demo.png" alt="Graphique" style="max-width:100%;border-radius:8px;">
            </div>
            <div class="dashboard-col dashboard-banner">
                <img src="assets/images/side-banner.png" alt="Banner promotion" style="max-width:100%;border-radius:8px;">
            </div>
        </div>

        <div class="dashboard-activities-wrap">
            <h3>Dernières activités</h3>
            <div class="dashboard-activities">
                <?php foreach ($activities as $a): ?>
                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-shipping-fast"></i></div>
                    <div class="activity-info">
                        <span><b>Colis:</b> <?= htmlspecialchars($a['numero_colis']) ?></span>
                        <span><b>Statut:</b> <?= htmlspecialchars($a['statut'] ?? '') ?></span>
                        <span><b>Créé le:</b> <?= $a['created_at'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
</body>
</html>
