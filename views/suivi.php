<?php
$colis = htmlspecialchars($_GET['colis'] ?? '');
?>
<section class="formulaire-section">
  <div class="container small">
    <h2>Suivi du colis <?= $colis ?></h2>
    <div class="suivi-box">
      <p>Statut actuel : <span class="etat etat-transit">En transit</span> (demo)</p>
      <ul>
        <li>Dernier mouvement : Arrivé à hub Fès le 14 Oct. 10h13</li>
        <li>Prochain mouvement : En cours de livraison...</li>
      </ul>
    </div>
  </div>
</section>
