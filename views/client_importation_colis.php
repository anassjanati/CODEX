<?php include 'partials/header.php'; ?>
<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">Importation de colis (Excel)</h1>
        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="fichier" required>
            <button type="submit" class="btn btn-success">Importer</button>
        </form>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
</body>
</html>
