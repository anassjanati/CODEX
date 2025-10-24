<nav class="sidebar" id="sidebar" aria-label="Navigation latérale">
  <ul>
    <li><a href="?page=client-dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
    <li>
      <button class="section-title" aria-expanded="false" aria-controls="submenu-colis">
        <i class="fas fa-box"></i> Colis <i class="fa fa-chevron-down menu-arrow"></i>
      </button>
      <ul class="submenu" id="submenu-colis" hidden>
        <li><a href="?page=colis-en-attente">Colis en attente</a></li>
        <li><a href="?page=importation-colis">Importation Colis</a></li>
        <li><a href="?page=mes-colis">Tous les Colis</a></li>
      </ul>
    </li>
    <li>
      <button class="section-title" aria-expanded="false" aria-controls="submenu-factures">
        <i class="fas fa-file-invoice"></i> Factures <i class="fa fa-chevron-down menu-arrow"></i>
      </button>
      <ul class="submenu" id="submenu-factures" hidden>
        <li><a href="#">Tous</a></li>
        <li><a href="#">Livré</a></li>
        <li><a href="#">Retourné</a></li>
      </ul>
    </li>
    <li>
      <button class="section-title" aria-expanded="false" aria-controls="submenu-livreurs">
        <i class="fas fa-user"></i> Livreurs <i class="fa fa-chevron-down menu-arrow"></i>
      </button>
      <ul class="submenu" id="submenu-livreurs" hidden>
        <li><a href="#">Responsable livreur</a></li>
        <li><a href="#">Appels</a></li>
      </ul>
    </li>
    <li><a href="?page=produits"><i class="fas fa-tags"></i> Produits</a></li>
    <li><a href="#"><i class="fa fa-exchange-alt"></i> Transfert de stock</a></li>
    <li><a href="?page=Bons-de-livraison"><i class="fas fa-list"></i> Bons livraison</a></li>
    <li><a href="#"><i class="fas fa-comments"></i> Demandes/Réclamations</a></li>
    <li><a href="#"><i class="fas fa-flag"></i> Villes</a></li>
    <li><a href="#"><i class="fas fa-sms"></i> Journal SMS</a></li>
    <li><a href="#"><i class="fas fa-book"></i> Journal d’activités</a></li>
    <li>
      <button class="section-title" aria-expanded="false" aria-controls="submenu-infos">
        <i class="fas fa-info-circle"></i> Mes informations <i class="fa fa-chevron-down menu-arrow"></i>
      </button>
      <ul class="submenu" id="submenu-infos" hidden>
        <li><a href="#">Mon compte</a></li>
        <li><a href="#">Notifications</a></li>
      </ul>
    </li>
    <li><a href="#"><i class="fas fa-graduation-cap"></i> Formation</a></li>
    <li><a href="#"><i class="fas fa-cog"></i> Paramètres</a></li>
  </ul>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Sidebar accordion logic
  document.querySelectorAll('.section-title').forEach(function(btn) {
    const li = btn.parentElement;
    const submenu = li.querySelector('.submenu');
    function toggleSection(forceOpen = null) {
      const willOpen = forceOpen !== null ? forceOpen : !li.classList.contains('open');
      // Close all other submenus (only one open at a time)
      document.querySelectorAll('.sidebar ul > li.open').forEach(function(openLi) {
        if (openLi !== li) {
          openLi.classList.remove('open');
          const openBtn = openLi.querySelector('.section-title');
          const openMenu = openLi.querySelector('.submenu');
          if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
          if (openMenu) openMenu.hidden = true;
        }
      });
      li.classList.toggle('open', willOpen);
      btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      if (submenu) submenu.hidden = !willOpen;
    }
    btn.addEventListener('click', function() { toggleSection(); });
    btn.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleSection();
      }
    });
  });
});
</script>
