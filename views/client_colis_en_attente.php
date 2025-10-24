<?php include 'partials/header.php';?>

<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">
        <h1 class="dashboard-title">Colis en attente</h1>
        <a href="#" class="btn btn-success mb-3" data-toggle="modal" data-target="#modalNouveauColis">
            + Nouveau Colis
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Code Envoi</th>
                        <th>Numéro Commande</th>
                        <th>Nom Complet</th>
                        <th>Montant</th>
                        <th>Date Création</th>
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
                        <td><?= htmlspecialchars($colis['montant'] ?? $colis['prix'] ?? '') ?> MAD</td>
                        <td><?= htmlspecialchars($colis['date_creation']) ?></td>
                        <td>
                            <a href="index.php?page=colis-detail&id=<?= $colis['id'] ?>" class="btn btn-sm btn-primary" title="Détail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="index.php?page=colis-edit&id=<?= $colis['id'] ?>" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="index.php?page=colis-delete&id=<?= $colis['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce colis ?')" title="Supprimer">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Aucun colis en attente.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Nouveau Colis -->
<div class="modal fade" id="modalNouveauColis" tabindex="-1" role="dialog" aria-labelledby="modalNouveauColisLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="post" action="index.php?page=ajout-colis" id="formNouveauColis">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalNouveauColisLabel">Nouveau Colis</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Numéro commande</label>
            <input type="text" name="numero_commande" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Produit à livrer</label>
            <select name="produit_id" id="produit_id" class="form-control" required onchange="updatePrix()">
              <option value="">-- Choisir un produit --</option>
              <?php foreach($produits as $prod): ?>
                <option value="<?= $prod['id'] ?>" data-prix="<?= $prod['prix'] ?>">
                  <?= htmlspecialchars($prod['nom']) ?> (<?= $prod['prix'] ?> MAD)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Prix</label>
            <input type="number" name="prix" class="form-control" required id="inputPrix">
          </div>
          <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="nom_complet" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" class="form-control" required>
          </div>
          <?php
            $villes = [];
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $res = $mysqli->query("SELECT id, nom FROM villes ORDER BY nom");
            while ($row = $res->fetch_assoc()) $villes[] = $row;
          ?>
          <div class="form-group">
            <label>Ville</label>
            <select name="ville_id" class="form-control" required>
              <option value="">-- Choisir une ville --</option>
              <?php foreach($villes as $ville): ?>
                <option value="<?= $ville['id'] ?>"><?= htmlspecialchars($ville['nom']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Quantité</label>
            <input type="number" name="quantite" value="1" class="form-control" required>
          </div>
          <div class="form-check">
            <input type="checkbox" name="ouverture_colis" value="1" class="form-check-input" id="ouverture_colis">
            <label class="form-check-label" for="ouverture_colis">Ouverture colis</label>
          </div>
          <div class="form-check">
            <input type="checkbox" name="recuperation_ancienne_colis" value="1" class="form-check-input" id="recup_colis">
            <label class="form-check-label" for="recup_colis">Récupération ancienne colis</label>
          </div>
          <div class="form-group">
            <label>Commentaire</label>
            <input type="text" name="commentaire" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Ajouter</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function updatePrix() {
    var select = document.getElementById('produit_id');
    var selectedOption = select.options[select.selectedIndex];
    var prix = selectedOption.getAttribute('data-prix');
    document.getElementById('inputPrix').value = prix ? prix : '';
}
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</body>
</html>
