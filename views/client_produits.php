<?php include 'partials/header.php'; ?>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">Ajouter un produit</h1>
        <?php if (!empty($message)) echo $message; ?>
        <form method="post" class="form-inline mb-4">
            <input class="form-control mr-2" type="text" name="nom" placeholder="Nom" required>
            <input class="form-control mr-2" type="text" name="reference" placeholder="Référence" required>
            <input class="form-control mr-2" type="number" name="prix" placeholder="Prix" required>
            <input class="form-control mr-2" type="number" name="stock" placeholder="Stock" required>
            <button type="submit" class="btn btn-success">Ajouter Produit</button>
        </form>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Réf</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Qté</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['reference']) ?></td>
                    <td><?= htmlspecialchars($p['nom']) ?></td>
                    <td><?= htmlspecialchars($p['prix']) ?> MAD</td>
                    <td><?= htmlspecialchars($p['stock']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'partials/footer.php'; ?>
