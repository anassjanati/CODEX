<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>
    <?php
      $title = isset($page_title) ? $page_title : 'COD';
      echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    ?>
  </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Public/assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<div class="main-header">
  <!-- Sidebar toggle button for mobile -->
  <button id="sidebarToggle" class="sidebar-toggle" aria-label="Ouvrir/fermer le menu">
    <i class="fas fa-bars"></i>
  </button>
  <div class="main-header-left">
    <img src="Public/assets/images/logo.png" alt="Logo" class="header-logo">
    <span class="header-date"><?= htmlspecialchars(date('l d F Y H:i:s'), ENT_QUOTES, 'UTF-8') ?></span>
  </div>
  <div class="main-header-center">
    <form class="search-form" action="#" method="get" role="search" aria-label="Recherche">
      <input type="search" placeholder="Search..." class="header-search" name="q" aria-label="Rechercher">
      <button type="submit" class="search-icon" aria-label="Lancer la recherche">
        <i class="fa fa-search" aria-hidden="true"></i>
      </button>
    </form>
  </div>
  <div class="main-header-right">
    <div class="profile-bloc">
      <button class="header-profile" id="profileIcon" aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdown">
        <img src="Public/assets/images/user-pp.png" class="profile-avatar" alt="profil">
        <span class="profile-name">
          <?= htmlspecialchars($_SESSION['client'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </span>
        <i class="fa fa-chevron-down" aria-hidden="true"></i>
      </button>
      <div class="profile-dropdown" id="profileDropdown" role="menu" aria-hidden="true">
        <a href="?page=mon-compte" class="profile-menu" role="menuitem">Mon compte</a>
        <a href="edit_compte.php" class="profile-menu" role="menuitem">Éditer mon compte</a>
        <a href="index.php?page=logout" class="profile-menu" role="menuitem">Déconnexion</a>
      </div>
    </div>
    <div class="notif-bloc">
      <button class="header-notif" id="notifIcon" aria-haspopup="true" aria-expanded="false" aria-controls="notifDropdown" aria-label="Notifications">
        <i class="fa fa-bell" aria-hidden="true"></i>
        <span class="notif-badge" id="notifCount">2</span>
      </button>
      <div class="notif-dropdown" id="notifDropdown" role="menu" aria-hidden="true">
        <div class="notif-title">Notifications</div>
        <div class="notif-item" role="menuitem">Colis n°1234 livré</div>
        <div class="notif-item" role="menuitem">Nouveau message client</div>
      </div>
    </div>
  </div>
</div>

<script>
// Dropdown logic for profile and notification menu
document.addEventListener('DOMContentLoaded', function() {
  const profileBtn = document.getElementById('profileIcon');
  const profileMenu = document.getElementById('profileDropdown');
  const notifBtn = document.getElementById('notifIcon');
  const notifMenu = document.getElementById('notifDropdown');

  function setMenuState(button, menu, open) {
    if (!button || !menu) return;
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    menu.classList.toggle('open', open);
    menu.setAttribute('aria-hidden', open ? 'false' : 'true');
  }
  function closeAllMenus() {
    setMenuState(profileBtn, profileMenu, false);
    setMenuState(notifBtn, notifMenu, false);
  }
  if (profileBtn) {
    profileBtn.addEventListener('click', function(e) {
      const isOpen = profileMenu.classList.contains('open');
      closeAllMenus();
      setMenuState(profileBtn, profileMenu, !isOpen);
      e.stopPropagation();
    });
  }
  if (notifBtn) {
    notifBtn.addEventListener('click', function(e) {
      const isOpen = notifMenu.classList.contains('open');
      closeAllMenus();
      setMenuState(notifBtn, notifMenu, !isOpen);
      e.stopPropagation();
    });
  }
  document.addEventListener('click', function() {
    closeAllMenus();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAllMenus();
  });
});
</script>

<!-- DO NOT open layout-wrapper or sidebar here! -->
