<?php include 'partials/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
.card {
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}
.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}
.btn-add-green {
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
}
.btn-add-green:hover {
    background-color: #218838;
}
.btn-remove-red {
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
}
.btn-remove-red:hover {
    background-color: #c82333;
}
</style>

<div class="layout-wrapper">
    <?php include 'partials/sidebar_client.php'; ?>
    <div class="main-content" id="main-content">

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="row">
            <!-- Détails Bon Livraison -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Détails Bon Livraison :</h5>
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" class="form-control" id="numero_bon" value="BL-<?= date('dmY-His') ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Colis disponibles pour ajout -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Colis Disponibles :</h5>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary">AFFICHAGE</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="location.reload()">ACTUALISER</button>
                            </div>
                            <div>
                                <input type="text" class="form-control form-control-sm" placeholder="Rechercher..." style="width: 250px;" id="searchDisponibles">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover" id="tableDisponibles">
                                <thead>
                                    <tr>
                                        <th style="width: 30px;"><input type="checkbox" id="selectAllDisponibles"></th>
                                        <th>Code d'envoi</th>
                                        <th>Destinataire</th>
                                        <th>Ville</th>
                                        <th>Prix</th>
                                        <th>Date création</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($colis_list)): ?>
                                        <?php foreach ($colis_list as $colis): ?>
                                            <tr data-colis-id="<?= $colis['id'] ?>">
                                                <td><input type="checkbox" class="colis-checkbox-disponible" value="<?= $colis['id'] ?>"></td>
                                                <td><?= htmlspecialchars($colis['code_envoi']) ?></td>
                                                <td><?= htmlspecialchars($colis['nom_complet']) ?></td>
                                                <td><?= htmlspecialchars($colis['ville_id']) ?></td>
                                                <td><?= htmlspecialchars($colis['montant'] ?? $colis['prix'] ?? '') ?> MAD</td>
                                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($colis['date_creation']))) ?></td>
                                                <td>
                                                    <button type="button" class="btn-add-green" onclick="ajouterColis(<?= $colis['id'] ?>)" title="Ajouter au bon">+</button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Aucun élément trouvé</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <small class="text-muted">Affichage de 0 à <?= count($colis_list) ?> sur <?= count($colis_list) ?> Colis disponibles</small>
                        
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Précédente</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Suivante</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Liste des Colis ajoutés au bon -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Liste des Colis :</h5>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary">AFFICHAGE</button>
                                <button type="button" class="btn btn-sm btn-outline-primary">ACTUALISER</button>
                            </div>
                            <div>
                                <input type="text" class="form-control form-control-sm" placeholder="Rechercher..." style="width: 250px;">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="tableColisAjoutes">
                                <thead>
                                    <tr>
                                        <th>Code d'envoi</th>
                                        <th>Destinataire</th>
                                        <th>Ville</th>
                                        <th>Prix</th>
                                        <th>Date création</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="colisAjoutesBody">
                                    <tr>
                                        <td colspan="6" class="text-center">Aucun élément trouvé</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <small class="text-muted" id="countAjoutes">Affichage de 0 à 0 sur 0 Colis bon livraison</small>
                        
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Précédente</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Suivante</button>
                        </div>

                        <div class="mt-3">
                            <button type="button" class="btn btn-success" onclick="genererBon()">Générer le Bon de Livraison</button>
                            <a href="index.php?page=Bons-de-livraison" class="btn btn-secondary">Retour à la liste</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Historique (Colis retirés) -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Historique Bon Livraison :</h5>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary">AFFICHAGE</button>
                                <button type="button" class="btn btn-sm btn-outline-primary">ACTUALISER</button>
                            </div>
                            <div>
                                <input type="text" class="form-control form-control-sm" placeholder="Rechercher..." style="width: 250px;">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Code d'envoi</th>
                                        <th>Destinataire</th>
                                        <th>Ville</th>
                                        <th>CRBT</th>
                                        <th>Date création</th>
                                    </tr>
                                </thead>
                                <tbody id="historiqueBody">
                                    <tr>
                                        <td colspan="5" class="text-center">Aucun élément trouvé</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <small class="text-muted">Affichage de 0 à 0 sur 0 Historique colis bon livraison</small>
                        
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Précédente</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Suivante</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// Tableau pour stocker les colis ajoutés
let colisAjoutes = [];

// Sélectionner tous les colis disponibles
document.getElementById('selectAllDisponibles')?.addEventListener('change', function() {
    document.querySelectorAll('.colis-checkbox-disponible').forEach(cb => cb.checked = this.checked);
});

// Ajouter un colis au bon
function ajouterColis(colisId) {
    let row = document.querySelector(`#tableDisponibles tr[data-colis-id="${colisId}"]`);
    if (!row) return;
    
    let codeEnvoi = row.cells[1].textContent;
    let destinataire = row.cells[2].textContent;
    let ville = row.cells[3].textContent;
    let prix = row.cells[4].textContent;
    let dateCreation = row.cells[5].textContent;
    
    // Ajouter au tableau
    colisAjoutes.push({
        id: colisId,
        code_envoi: codeEnvoi,
        destinataire: destinataire,
        ville: ville,
        prix: prix,
        date_creation: dateCreation
    });
    
    // Retirer de la liste disponible
    row.remove();
    
    // Mettre à jour la liste des colis ajoutés
    afficherColisAjoutes();
    
    // Message de succès
    alert('Colis affecté au bon livraison avec succès');
}

// Afficher les colis ajoutés
function afficherColisAjoutes() {
    let tbody = document.getElementById('colisAjoutesBody');
    tbody.innerHTML = '';
    
    if (colisAjoutes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun élément trouvé</td></tr>';
    } else {
        colisAjoutes.forEach(colis => {
            let tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${colis.code_envoi}</td>
                <td>${colis.destinataire}</td>
                <td>${colis.ville}</td>
                <td>${colis.prix}</td>
                <td>${colis.date_creation}</td>
                <td>
                    <button type="button" class="btn-remove-red" onclick="retirerColis(${colis.id})" title="Retirer du bon">×</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }
    
    document.getElementById('countAjoutes').textContent = 
        `Affichage de 0 à ${colisAjoutes.length} sur ${colisAjoutes.length} Colis bon livraison`;
}

// Retirer un colis du bon
// Retirer un colis du bon
function retirerColis(colisId) {
    let colis = colisAjoutes.find(c => c.id === colisId);
    if (!colis) return;
    
    // Retirer du tableau
    colisAjoutes = colisAjoutes.filter(c => c.id !== colisId);
    
    // Ajouter à l'historique
    let historiqueBody = document.getElementById('historiqueBody');
    if (historiqueBody.querySelector('td[colspan]')) {
        historiqueBody.innerHTML = '';
    }
    let tr = document.createElement('tr');
    tr.innerHTML = `
        <td>${colis.code_envoi}</td>
        <td>${colis.destinataire}</td>
        <td>${colis.ville}</td>
        <td>${colis.prix}</td>
        <td>${colis.date_creation}</td>
    `;
    historiqueBody.appendChild(tr);
    
    // Mettre à jour l'affichage
    afficherColisAjoutes();
    
    alert('Colis retiré du bon de livraison');
}

// Générer le bon de livraison
function genererBon() {
    if (colisAjoutes.length === 0) {
        alert('Veuillez ajouter au moins un colis au bon de livraison');
        return;
    }
    
    // Préparer les IDs des colis
    let colisIds = colisAjoutes.map(c => c.id);
    
    // Envoyer la requête au serveur
    let form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?page=generer-bon-livraison';
    
    colisIds.forEach(id => {
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'colis_selection[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

// Recherche dans les colis disponibles
document.getElementById('searchDisponibles')?.addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableDisponibles tbody tr');
    
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php include 'partials/footer.php'; ?>
