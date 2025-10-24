<?php include __DIR__ . '/partials/header.php'; ?>

<style>
  /* Header fixed styling */
  .header-fixed {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 58px;
    background: #2c3840;
    color: #fff;
    z-index: 1100;
    box-shadow: 0 2px 8px #0001;
    display: flex;
    align-items: center;
    padding: 0 28px;
  }
  .sidebar-fixed {
    position: fixed;
    top: 58px; /* BELOW header! */
    left: 0;
    width: 240px;
    height: calc(100vh - 58px);
    background: #374151;
    color: #fff;
    box-shadow: 0 0 8px #0002;
    z-index: 1000;
    padding-top: 15px;
  }
  .main-content {
    margin-top: 58px; /* Start below header */
    margin-left: 240px; /* Start after sidebar */
    padding: 32px 16px;
    background: #f5f6fa;
    min-height: calc(100vh - 58px);
  }
  @media (max-width: 768px) {
    .header-fixed, .sidebar-fixed { position: static; width: 100%; }
    .sidebar-fixed { height: auto; }
    .main-content { margin: 0; }
  }
  /* style for cards, etc. */
  .card { border-radius: 1rem; box-shadow: 0 2px 10px #0001; }
  .badge { font-size: 1rem; border-radius: .5rem; padding: .5em 1em; }
  .table thead { background: #007bff; color: #fff; }
  .btn-sm { margin: 0 .2em; }
</style>

<!-- Example header (should be in partials/header.php, or copy here if not using a separate file) -->
<div class="header-fixed">
  <span style="font-weight:600; font-size:1.2rem;"><i class="fas fa-truck"></i> Tableau de bord Livreur</span>
  <span style="margin-left:auto;">Wednesday 22 October 2025 11:12</span>
</div>

<div class="sidebar-fixed">
  <div class="py-4 px-3">
    <ul class="list-unstyled">
      <li class="mb-3"><i class="fas fa-box-open"></i> 
        <a href="index.php?page=livreur-dashboard" class="text-white">Mes Colis</a>
      </li>
      <li class="mb-3"><i class="fas fa-user"></i> 
        <a href="index.php?page=profil" class="text-white">Profil</a>
      </li>
      <li class="mb-3"><i class="fas fa-sign-out-alt text-danger"></i>
        <a href="index.php?page=logout" class="text-danger">Déconnexion</a>
      </li>
    </ul>
  </div>
</div>

<div class="main-content">
  <div class="jumbotron text-center mb-4" style="background: linear-gradient(90deg,#3b82f6,#0ea5e9); color:#fff;">
    <h3>Bonjour, <span><?= htmlspecialchars($livreur['nom'] ?? '') ?></span></h3>
    <a href="index.php?page=logout" class="btn btn-light btn-lg mt-3">
      <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
  </div>
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="card bg-info text-white">
        <div class="card-body">
          <h5>Total Colis</h5>
          <h2><?= isset($colis_list) ? count($colis_list) : 0 ?></h2>
        </div>
      </div>
    </div>
    <!-- Add more stat cards if wanted -->
  </div>
  <div class="card p-4 shadow">
    <h4 class="mb-4">Vos colis assignés</h4>
    <?php if (isset($colis_list) && count($colis_list)): ?>
    <div class="table-responsive">
      <table class="table table-hover table-striped rounded shadow">
        <thead>
          <tr>
            <th>Code Envoi</th>
            <th>Client</th>
            <th>Date création</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($colis_list as $colis): ?>
          <tr>
            <td><?= htmlspecialchars($colis['code_envoi']) ?></td>
            <td><?= htmlspecialchars($colis['client_nom']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($colis['date_creation'])) ?></td>
            <td><span class="badge badge-success"><?= number_format($colis['montant'], 2) ?> MAD</span></td>
            <td>
              <?php if ($colis['statut'] === 'Livré'): ?>
                <span class="badge badge-success">Livré</span>
              <?php elseif ($colis['statut'] === 'Retourné'): ?>
                <span class="badge badge-warning">Retourné</span>
              <?php else: ?>
                <span class="badge badge-info"><?= htmlspecialchars($colis['statut']) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <form method="post" action="index.php?page=livreur-colis-status" class="d-inline">
                <input type="hidden" name="id" value="<?= $colis['id'] ?>">
                <button name="statut" value="Livré" class="btn btn-success btn-sm" title="Livrer"><i class="fas fa-check"></i></button>
                <button name="statut" value="Retourné" class="btn btn-warning btn-sm" title="Retourner"><i class="fas fa-undo"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="alert alert-info text-center">Aucun colis assigné pour livraison.</div>
    <?php endif; ?>
  </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
