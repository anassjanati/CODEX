<nav class="sidebar" id="sidebar" aria-label="Navigation latérale">
  <ul>
    <li><a href="?page=admin-dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
    <li><a href="?page=clients"><i class="fas fa-users"></i> Clients</a></li>
    <li>
      <!-- Main menu for livreurs with submenu-->
      <a href="#" class="sidebar-link" style="display:flex; align-items:center; justify-content:space-between;">
        <span><i class="fas fa-user"></i> Livreurs</span>
        <i class="fas fa-angle-down"></i>
      </a>
      <ul class="submenu" style="list-style:none; padding-left:20px; margin-top:6px;">
        <li>
          <a href="?page=admin-livreurs"><i class="fas fa-list"></i> Tous les livreurs</a>
        </li>
        <li>
          <a href="?page=admin-add-livreur"><i class="fas fa-plus-circle"></i> Ajouter livreur</a>
        </li>
      </ul>
    </li>
    <li><a href="?page=admin-colis"><i class="fas fa-box"></i> Colis</a></li>
    <li><a href="?page=admin-produits"><i class="fas fa-tags"></i> Produits</a></li>
    <li><a href="?page=admin-villes"><i class="fas fa-flag"></i> Villes</a></li>
    <li><a href="?page=admin-factures"><i class="fas fa-file-invoice"></i> Factures</a></li>
    <li><a href="?page=admin-parametres"><i class="fas fa-cog"></i> Paramètres</a></li>
    <!-- Plus d’éléments gestion (logs, rappels, stats globales, etc.) -->
  </ul>
</nav>
<style>
  ul.submenu { display: block; }
</style>
<script>
function toggleSubmenu(id) {
  var el = document.getElementById(id);
  el.style.display = (el.style.display === "none") ? "block" : "none";
}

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
